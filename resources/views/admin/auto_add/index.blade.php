@extends('admin.layouts.master')
@section('title', $pageTitle)
@section('content')
<section class="oftions">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="header-top d-flex justify-content-between align-items-center">
                    <h3 class="section-title">
                        {{ $pageTitle }} Settings
                        @if(isset($isRunning))
                            @if($isRunning)
                                <span class="badge bg-success text-white" style="font-size: 12px; vertical-align: middle;">Running</span>
                            @else
                                <span class="badge bg-danger text-white" style="font-size: 12px; vertical-align: middle;">Stopped</span>
                            @endif
                        @endif
                    </h3>
                    <div class="buttons">
                         <form action="{{ route('admin.auto_add.clear_logs') }}" method="POST" class="d-inline ml-2">
                             @csrf
                             <input type="hidden" name="type" value="{{ $settings['type'] }}">
                             <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="las la-trash"></i> Clear Logs</button>
                         </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Settings Form -->
            <div class="col-lg-6">
                <div class="bg-white redious-border rounded-20 p-20 p-sm-30">
                    <form action="{{ route($routePrefix . '.update') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="enabled" class="form-label">Enable Auto Add</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enabled" name="enabled" value="1" {{ $settings['enabled'] ? 'checked' : '' }}>
                                <label class="form-check-label" for="enabled">Enable background service to automatically add content</label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="interval" class="form-label">Interval (Minutes)</label>
                            <input type="number" class="form-control" id="interval" name="interval" value="{{ $settings['interval'] ?? 60 }}" min="5">
                            <small class="text-muted">How often the service checks for new content.</small>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="year_start" class="form-label">Start Year</label>
                                <input type="number" class="form-control" id="year_start" name="year_start" value="{{ $settings['year_start'] ?? date('Y') }}" min="1900">
                            </div>
                            <div class="col-md-6">
                                <label for="year_end" class="form-label">End Year</label>
                                <input type="number" class="form-control" id="year_end" name="year_end" value="{{ $settings['year_end'] ?? date('Y') }}" min="1900">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="fetch_mode" class="form-label">Fetch Mode</label>
                            <select class="form-select" id="fetch_mode" name="fetch_mode">
                                <option value="popular" {{ ($settings['fetch_mode'] ?? 'popular') == 'popular' ? 'selected' : '' }}>Popular</option>
                                <option value="top_rated" {{ ($settings['fetch_mode'] ?? '') == 'top_rated' ? 'selected' : '' }}>Top Rated</option>
                                <option value="trending" {{ ($settings['fetch_mode'] ?? '') == 'trending' ? 'selected' : '' }}>Trending</option>
                                <option value="recommended" {{ ($settings['fetch_mode'] ?? '') == 'recommended' ? 'selected' : '' }}>Recommended</option>
                                <option value="blockbuster" {{ ($settings['fetch_mode'] ?? '') == 'blockbuster' ? 'selected' : '' }}>Blockbuster</option>
                            </select>
                            <small class="text-muted">Select the criteria for fetching content.</small>
                        </div>

                        <button type="submit" class="btn sg-btn-primary">Save Settings</button>
                    </form>
                </div>
            </div>

            <!-- History Log -->
            <div class="col-lg-6">
                <div class="bg-white redious-border rounded-20 p-20 p-sm-30">
                    <h4 class="mb-4">Activity Log</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Content</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                <tr>
                                    <td>
                                        {{ str_replace(
                                            ['seconds', 'second', 'minutes', 'minute', 'hours', 'hour', 'weeks', 'week'], 
                                            ['secs', 'sec', 'mins', 'min', 'hrs', 'hr', 'wks', 'wk'], 
                                            $log->created_at->diffForHumans()
                                        ) }}
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $log->content_type }}</span>
                                        {{ $log->content_title }}
                                    </td>
                                    <td>
                                        @if($log->status == 'success')
                                            <span class="text-success" title="Success"><i class="las la-check-circle" style="font-size: 20px;"></i></span>
                                        @else
                                            <span class="text-danger" title="{{ $log->message }}"><i class="las la-times-circle" style="font-size: 20px;"></i></span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center">No logs found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-4">
                            {{ $logs->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
