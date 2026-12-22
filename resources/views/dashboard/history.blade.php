@use('App\Enums\HistoryFilter')
@use('App\Enums\TransactionType')
@use('App\Support\Format')
<section class="card history" id="riwayat" aria-labelledby="history-title" data-reveal>
    <header class="history__header">
        <div class="history__title">
            <span class="avatar"><x-mascot pose="receipt" /></span>
            <h2 class="heading" id="history-title">Riwayat Transaksi</h2>
        </div>
        <nav class="history__filters" aria-label="Filter transaksi">
            @foreach (HistoryFilter::cases() as $option)
                <a @class(['chip', 'chip--active' => $option === $filter]) @if ($option === $filter) aria-current="true" @endif
                    href="{{ route('dashboard', array_filter(['month' => $selection->key(), 'filter' => $option->value, 'q' => $search])) }}#riwayat">{{ $option->label() }}</a>
            @endforeach
        </nav>
    </header>

    @if ($search !== '')
        <p class="text-muted">
            Hasil untuk "{{ $search }}" di {{ $selection->label() }}.
            <a href="{{ route('dashboard', ['month' => $selection->key(), 'filter' => $filter->value]) }}#riwayat">Hapus pencarian</a>
        </p>
    @endif

    @if ($transactions->isEmpty())
        <div class="empty empty--panel">
            <x-mascot class="empty__mascot" pose="empty-wallet" />
            @if ($search !== '' || $filter->type() !== null)
                <p class="empty__title">Belum ada transaksi yang cocok</p>
                <p class="text-muted">Coba ubah kata kunci pencarian atau pilih filter lain.</p>
            @else
                <p class="empty__title">Belum ada transaksi di {{ $selection->label() }}</p>
                <button class="button button--yellow" type="button" data-transaction-create>+ Catat Transaksi</button>
            @endif
        </div>
    @else
        <div class="table-frame">
            <table class="transactions">
                <thead>
                    <tr>
                        <th scope="col">Transaksi</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Kategori</th>
                        <th scope="col" class="transactions__amount">Nominal</th>
                        <th scope="col" class="transactions__actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $transaction)
                        @php($isIncome = $transaction->type === TransactionType::Income)
                        <tr>
                            <td class="transactions__name">
                                <span @class(['tile', 'tile--lime' => $isIncome])><x-icon :name="$transaction->category->icon" /></span>
                                <span>
                                    {{ $transaction->title }}
                                    @if ($transaction->note)
                                        <small class="transactions__note">{{ $transaction->note }}</small>
                                    @endif
                                </span>
                            </td>
                            <td class="transactions__date">{{ $transaction->date->translatedFormat('d M Y') }}</td>
                            <td class="transactions__category"><span @class(['tag', 'tag--income' => $isIncome])>{{ $transaction->category->name }}</span></td>
                            <td class="transactions__amount">
                                <span @class(['amount', 'amount--income' => $isIncome])>{{ $isIncome ? '+' : '' }}{{ Format::rupiah($isIncome ? $transaction->amount : -$transaction->amount) }}</span>
                            </td>
                            <td class="transactions__actions">
                                <button class="icon-button" type="button" aria-label="Edit {{ $transaction->title }}"
                                    data-transaction-edit
                                    data-url="{{ route('transactions.update', $transaction) }}"
                                    data-id="{{ $transaction->id }}"
                                    data-type="{{ $transaction->type->value }}"
                                    data-title="{{ $transaction->title }}"
                                    data-amount="{{ $transaction->amount }}"
                                    data-category="{{ $transaction->category_id }}"
                                    data-date="{{ $transaction->date->toDateString() }}"
                                    data-note="{{ $transaction->note }}"><x-icon name="edit" /></button>
                                <button class="icon-button" type="button" aria-label="Hapus {{ $transaction->title }}"
                                    data-delete-url="{{ route('transactions.destroy', $transaction) }}"
                                    data-delete-name="{{ $transaction->title }}"><x-icon name="delete" /></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$transactions" />
    @endif
</section>
