<form method="GET" action="{{ route($route) }}" class="admin-filter">
    <select name="{{ $name ?? 'status' }}" onchange="this.form.submit()">
        @foreach($options as $value => $label)
            <option value="{{ $value }}"@selected($status === $value)>{{ $label }}</option>
        @endforeach
    </select>
</form>
