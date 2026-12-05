@auth
    @if($conference->participants->contains('id', auth()->id()))
        <span class="badge text-bg-success">
            {{ __('messages.registered') }}
        </span>
    @else
        <form class="inline" method="post"
              action="{{ route('client.register', $conference->id) }}">
            @csrf
            <button class="btn btn-primary">
                {{ __('messages.register') }}
            </button>
        </form>
    @endif
@endauth