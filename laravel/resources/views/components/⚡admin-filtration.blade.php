<?php

use App\Models\Application;
use App\Models\PaymentMethod;
use App\Models\Status;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    #[Url]
    public $search = '';

    #[Url]
    public $status = '';

    #[Url]
    public $payment = '';

    #[Url]
    public $sort = 'date_asc';

    public function clearFilters(): void
    {
        $this->reset('search', 'status', 'payment', 'sort');
        $this->resetPage();
    }

    public function updated($property): void
    {
        if (in_array($property, ['search', 'status', 'payment', 'sort'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        Gate::authorize('manage-applications');
        $statuses = Status::query()->orderBy('id')->pluck('name', 'id')->all();
        $paymentMethods = PaymentMethod::query()->orderBy('id')->pluck('name', 'id')->all();
        $query = Application::query()->with(['user', 'status', 'paymentMethod']);

        $search = is_string($this->search) ? mb_substr(trim(str_replace("\0", '', $this->search)), 0, 200) : '';
        if ($search !== '') {
            $needle = strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']);
            $query->whereRaw("program_name ILIKE ? ESCAPE '!'", ["%{$needle}%"]);
        }

        if (is_string($this->status) && array_key_exists($this->status, $statuses)) {
            $query->where('status_id', $this->status);
        }

        if ($this->payment === 'none') {
            $query->whereNull('payment_method_id');
        } elseif (is_string($this->payment) && array_key_exists($this->payment, $paymentMethods)) {
            $query->where('payment_method_id', $this->payment);
        }

        $direction = $this->sort === 'date_desc' ? 'asc' : 'desc';
        $applications = $query->orderBy('created_at', $direction)->orderBy('id', $direction)->paginate(15);

        return $this->view(compact('applications', 'statuses', 'paymentMethods'));
    }
};
?>

<div>

    <div class="bg-white border rounded-3 p-3 mb-4">
        <div class="row g-3">
            <x-bf::search name="search" label="Название программы" maxlength="200" wire:model.live.debounce.500ms="search"
                          group:class="col-sm-6 col-lg-4" />
            <x-bf::select name="filter-status" label="Статус" :choices="['' => 'Все статусы'] + $statuses"
                          wire:model.live="status" group:class="col-sm-6 col-lg-2" />
            <x-bf::select name="filter-payment" label="Способ оплаты"
                          :choices="['' => 'Все способы оплаты', 'none' => 'Без оплаты'] + $paymentMethods"
                          wire:model.live="payment" group:class="col-sm-6 col-lg-3" />
            <x-bf::select name="filter-sort" label="По дате создания"
                          :choices="['date_asc' => 'Сначала новые', 'date_desc' => 'Сначала старые']"
                          wire:model.live="sort" group:class="col-sm-6 col-lg-3" />
        </div>
        <button type="button" class="btn btn-outline-primary mt-3" wire:click="clearFilters">Сбросить</button>
    </div>
    <div class="table-responsive border rounded-3 bg-white" role="region" aria-label="Все заявки" tabindex="0">
        <table class="table table-hover admin-table align-middle mb-0">
            <caption class="visually-hidden">Все заявки</caption>
            <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">ID</th>
                    <th scope="col">Программа</th>
                    <th scope="col">Пользователь</th>
                    <th scope="col">Дата начала</th>
                    <th scope="col">Создана</th>
                    <th scope="col">Статус</th>
                    <th scope="col">Способ оплаты</th>
                    <th scope="col">Изменение статуса</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($applications as $application)
                    <tr wire:key="application-{{ $application->id }}">
                        <td>{{ $applications->firstItem() + $loop->index }}</td>
                        <td>{{ $application->id }}</td>
                        <th scope="row" class="admin-program">{{ $application->program_name }}</th>
                        <td class="text-break">{{ $application->user->full_name }}</td>
                        <td class="text-nowrap">
                            <time datetime="{{ $application->desired_start_date->toDateString() }}">
                                {{ $application->desired_start_date->format('d.m.Y') }}
                            </time>
                        </td>
                        <td class="text-nowrap">
                            <time datetime="{{ $application->created_at->toIso8601String() }}">
                                {{ $application->created_at->setTimezone('Europe/Moscow')->format('d.m.Y H:i') }}
                            </time>
                        </td>
                        <td><span class="badge application-status">{{ $application->status->name }}</span></td>
                        <td>{{ $application->paymentMethod?->name ?? 'Без оплаты' }}</td>
                        <td>
                            @php($statusError = $errors->getBag('application-'.$application->id)->first('status'))
                            <x-bf::form :route="['applications.update', $application->id]" method="patch" class="admin-status-form">
                                <div class="d-flex align-items-start gap-2">
                                    <x-bf::select :name="'status-'.$application->id" input:name="status" :choices="$statuses"
                                                  :selected="$application->status_id" :label="'Статус заявки №'.$application->id"
                                                  label:class="visually-hidden" group:class="flex-grow-1 mb-0" size="sm" required
                                                  :class="$statusError !== '' ? 'is-invalid' : ''"
                                                  :aria-invalid="$statusError !== '' ? 'true' : null"
                                                  :aria-describedby="$statusError !== '' ? 'status-error-'.$application->id : null" />
                                    <x-bf::submit class="btn btn-primary btn-sm">Сохранить</x-bf::submit>
                                </div>
                                @if ($statusError !== '')
                                    <div class="invalid-feedback d-block" id="status-error-{{ $application->id }}">{{ $statusError }}</div>
                                @endif
                            </x-bf::form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="p-4" colspan="9">Заявок не найдено.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $applications->links('livewire::bootstrap') }}
    </div>
</div>
