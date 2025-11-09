@extends("layout.index")

@section("content")
    <h2 style="margin-block:2rem;">Popular</h2>
    <div class="row">
        @foreach ($courses as $course)
            @include("components.course_card", ["course" => $course])
        @endforeach
        <div>
            {{ $courses->links() }}
        </div>
    </div>
@endsection
