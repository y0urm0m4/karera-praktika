-- Запускается после обновления PHP-модели пользователя.
BEGIN;

LOCK TABLE public.users IN ACCESS EXCLUSIVE MODE;

DO $$
BEGIN
    IF EXISTS (
        SELECT 1 FROM information_schema.columns
        WHERE table_schema = 'public' AND table_name = 'users' AND column_name = 'is_admin'
    ) THEN
        IF EXISTS (
            SELECT 1 FROM public.users
            WHERE role_id IS DISTINCT FROM CASE WHEN is_admin THEN 2 ELSE 1 END
        ) THEN
            RAISE EXCEPTION 'Legacy and new roles disagree; nothing was removed';
        END IF;

        ALTER TABLE public.users DROP COLUMN is_admin;
    END IF;
END $$;

COMMIT;
