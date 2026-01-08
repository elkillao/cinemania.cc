<?php

namespace App\DataTables\Admin;

use App\Models\Movie;
use App\Models\WatchHistory;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;

class MovieDataTable extends DataTable
{public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('thumbnail', function ($movie) {
                return view('admin.movies.image', compact('movie'));
            })
            ->addColumn('title', function ($movie) {
                return $movie->title;
            })
            ->addColumn('description', function ($movie) {
                return substr_replace(strip_tags($movie->description), '...', 100);
            })
            ->addColumn('video_type', function ($movie) {
                return $movie->type?->video_type ?? __('Imported');
            })
            ->addColumn('video_quality', function ($movie) {
                return $movie->quality?->quality ?? __('full_hd');
            })
            ->addColumn('views', function ($movie) {
                $history = WatchHistory::where('watchable_type', 'movie')->where('watchable_id', $movie->id)->count();
                return $history;
            })
            ->addColumn('status', function ($movie) {
                return $movie->status == 1 ? __('publish'):__('hidden');
            })
            ->addColumn('option', function ($movie) {
                return view('admin.movies.action', compact('movie'));
            })
            ->setRowId('id');
    }

	public function query(): QueryBuilder
	{
		$search = request('search.value');
        return Movie::when($this->request->search['value'] ?? false, function ($query) {
            $search = $this->request->search['value'];
            $query->where('title', 'like', "%$search%")
                ->orWhere('slug', 'like', "%$search%");
        })
        ->latest()
        ->newQuery();
	}

	public function html(): HtmlBuilder
    {
        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->selectStyleSingle()
            ->setTableAttribute('style', 'width:99.8%')
            ->footerCallback('function ( row, data, start, end, display ) {

                $(".dataTables_length select").addClass("form-select form-select-lg without_search mb-3");
                selectionFields();
            }')
            ->parameters([
                'dom'        => 'Blfrtip',
                'buttons'    => [
                    [],
                ],
                'lengthMenu' => [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                'language'   => [
                    'searchPlaceholder' => __('search'),
                    'lengthMenu'        => '_MENU_ '.__('movie_per_page'),
                    'search'            => '',
                ],
            ]);
    }

    public function getColumns(): array
    {
        return [
			Column::computed('id')->data('DT_RowIndex')->title('#')->searchable(false)->width(10),
            Column::computed('thumbnail')->title(__('thumbnail')),
            Column::computed('title')->title(__('title')),
            Column::computed('description')->title(__('description')),
            Column::computed('video_type')->title(__('video_type')),
            Column::computed('video_quality')->title(__('video_quality')),
            Column::computed('views')->title(__('views')),
            Column::computed('status')->title(__('status')),
            Column::computed('option')->title(__('option')),
           
        ];
    }

    protected function filename(): string
    {
        return 'Currency_'.date('YmdHis');
    }


}