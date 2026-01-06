<?php

namespace App\DataTables;

use App\Models\Presence;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PresencesDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Presence> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('tgl', function ($query) {
                return date('d, F Y', strtotime($query->tgl_kegiatan));
            })
            ->addColumn('waktu_mulai', function ($query) {
                return date('H:i', strtotime($query->tgl_kegiatan));
            })
            ->addColumn('status', function ($query) {
                // Badge warna sesuai status
                $badgeClass = match ($query->status) {
                    'terjadwal'   => 'badge bg-primary',
                    'berlangsung' => 'badge bg-warning text-dark',
                    'selesai'     => 'badge bg-success',
                    'dibatalkan'  => 'badge bg-danger',
                    default       => 'badge bg-secondary',
                };
                return "<span class='{$badgeClass}'>" . ucfirst($query->status) . "</span>";
            })
            ->addColumn('action', function ($query) {
                $btnDetail = "<a href='" . route('presence.show', $query->id) . "' class='btn btn-secondary btn-sm'>Detail</a>";
                $btnEdit   = "<a href='" . route('presence.edit', $query->id) . "' class='btn btn-warning btn-sm'>Edit</a>";
                $btnDelete = "<a href='" . route('presence.destroy', $query->id) . "' class='btn btn-danger btn-sm btn-delete'>Hapus</a>";

                return "{$btnDetail} {$btnEdit} {$btnDelete}";
            })
            ->rawColumns(['status', 'action']) // biar HTML badge dan tombol tidak di-escape
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Presence>
     */
    public function query(Presence $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the HTML builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('presences-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload'),
            ]);
    }

    /**
     * Get the DataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')
                ->title('No')
                ->render('meta.row + meta.settings._iDisplayStart + 1;')
                ->width(50),
            Column::make('nama_kegiatan')
                ->title('Nama Kegiatan'),
            Column::make('tgl')
                ->title('Tanggal'),
            Column::make('waktu_mulai')
                ->title('Waktu Mulai'),
            Column::make('status')
                ->title('Status'),
            Column::computed('action')
                ->title('Aksi')
                ->exportable(false)
                ->printable(false)
                ->width(250)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Presences_' . date('YmdHis');
    }
}
