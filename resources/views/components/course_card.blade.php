<div class="col-4 mb-5">
    <img class="bg-secondary rounded-2 mb-4 w-full" style="height:20rem;width:100%;object-fit:cover;"
        src={{ $course->imageURL }} alt="">
    <h2 class="fs-4 mb-1">{{ $course->name }}</h2>
    <div class="row">
        <p class="mb-0 col-auto text-secondary">{{ $course->created_at->format("d M Y") }}</p>
        <p class="mb-0 col-auto px-0">|</p>
        <p class="mb-0 col-auto text-start text-secondary mx-0">By {{ $course->author }}</p>
    </div>
    <p class="text-truncate mt-2 text-secondary mb-4">{{ $course->description }}</p>
    <a class="button" style="width:100%;" href="/detail/{{ $course->id }}">Read More</a>
</div>
