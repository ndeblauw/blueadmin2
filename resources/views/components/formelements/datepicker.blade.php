<div class="{{$size}}">
    <div class="form-group">
        <label for="{{ $id }}">{!! $label !!}&nbsp;{!! $required  !!}</label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    <i class="far fa-calendar-alt"></i>
                </span>
            </div>
            @if($type === 'datetime-local')
                {{-- Browsers submit 2026-12-24T14:30, the hidden field keeps submitting 2026-12-24 14:30:00 --}}
                <input type="hidden" name="{{ $name }}" value="{{ $date ? $date->format('Y-m-d H:i:s') : '' }}" {{ $disabled }}>
                <input type="datetime-local" id="{{ $id }}" value="{{ $date ? $date->format('Y-m-d\TH:i') : '' }}"
                       class="form-control {{ $errors->first($name) ? 'is-invalid' : '' }}"
                       oninput="this.previousElementSibling.value = this.value && this.value.replace('T', ' ') + ':00'"
                       {{ $disabled }}
                >
            @else
                <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}"
                       value="{{ $date ? $date->format($type === 'date' ? 'Y-m-d' : 'H:i') : '' }}"
                       class="form-control {{ $errors->first($name) ? 'is-invalid' : '' }}"
                       {{ $disabled }}
                >
            @endif
        </div>
        @include('BlueAdminComponents::formelements._errorandcomment')
    </div>
</div>
