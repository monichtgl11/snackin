@foreach($products as $p)
  @include('partials.card', ['p' => $p])
@endforeach
