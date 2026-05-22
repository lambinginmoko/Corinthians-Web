@if(auth()->check() && (auth()->user()->role ?? null) === 'admin')
	<a href="{{ route('admin.invites.index') }}" class="btn btn-login">Agent</a>
@endif


