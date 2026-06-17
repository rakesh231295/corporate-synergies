@extends('admin.layouts.app')
@section('title','Site Settings')
@section('page-title','Site Settings')

@section('content')
<div class="page-header">
    <div><h1>Site Settings</h1><p>Manage contact info, hero text, stats, and about section</p></div>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf @method('POST')

    @foreach($settings as $group => $groupSettings)
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <span class="card-title" style="text-transform:capitalize">{{ $group }} Settings</span>
        </div>
        <div class="form-grid form-grid-2">
            @foreach($groupSettings as $setting)
            <div class="form-group {{ in_array($setting->type, ['textarea']) ? 'full' : '' }}">
                <label>{{ $setting->label ?? $setting->key }}</label>
                @if($setting->type === 'textarea')
                    <textarea name="{{ $setting->key }}" rows="3">{{ old($setting->key, $setting->value) }}</textarea>
                @else
                    <input type="text" name="{{ $setting->key }}" value="{{ old($setting->key, $setting->value) }}">
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endforeach

    <div style="display:flex;gap:12px;">
        <button type="submit" class="btn-sm btn-primary btn-lg">Save All Settings</button>
    </div>
</form>
@endsection
