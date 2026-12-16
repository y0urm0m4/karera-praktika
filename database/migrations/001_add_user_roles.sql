-- Практическая работа № 9. Перенос ролей в отдельный справочник.
BEGIN;

CREATE TABLE IF NOT EXISTS public.roles (
    id smallint PRIMARY KEY,
    name varchar(25) NOT NULL UNIQUE CHECK (btrim(name) <> '')
);

INSERT INTO public.roles (id, name)
VALUES (1, 'user'), (2, 'admin')
ON CONFLICT (id) DO NOTHING;

DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM public.roles WHERE id = 1 AND name = 'user')
       OR NOT EXISTS (SELECT 1 FROM public.roles WHERE id = 2 AND name = 'admin') THEN
        RAISE EXCEPTION 'Role IDs conflict with the expected user/admin mapping';
    END IF;
END $$;

ALTER TABLE public.users ADD COLUMN IF NOT EXISTS role_id smallint;

DO $$
BEGIN
    IF EXISTS (
        SELECT 1 FROM information_schema.columns
        WHERE table_schema = 'public' AND table_name = 'users' AND column_name = 'is_admin'
    ) THEN
        UPDATE public.users SET role_id = CASE WHEN is_admin THEN 2 ELSE 1 END
        WHERE role_id IS NULL;
    END IF;

    IF NOT EXISTS (
        SELECT 1 FROM pg_constraint
        WHERE conrelid = 'public.users'::regclass AND conname = 'users_role_id_fkey'
    ) THEN
        ALTER TABLE public.users
            ADD CONSTRAINT users_role_id_fkey FOREIGN KEY (role_id) REFERENCES public.roles (id);
    END IF;
END $$;

ALTER TABLE public.users ALTER COLUMN role_id SET DEFAULT 1;
ALTER TABLE public.users ALTER COLUMN role_id SET NOT NULL;

COMMIT;
