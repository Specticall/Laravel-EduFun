<nav class="d-flex justify-content-center px-4">
    <div class="container-fluid section row justify-content-between py-4 navbar-container">
        <div class="col-auto">Edu Fun</div>
        <div class="navbar-links row col-auto">
            <a href="/home" class="col text-nowrap text-decoration-none text-black">Home</a>
            <div class="col" style="position:relative;display:inline;">
                <a class="col text-nowrap text-decoration-none text-black category-cta">Categories</a>
                <ul class="navbar__dropdown">
                    @foreach ($categoryList as $category)
                        <a style="display:block;cursor:pointer;"
                            class="text-nowrap text-secondary {{ Request::is("courses/{$category}") ? "selected" : "" }}"
                            href="/courses/{{ $category }}">
                            {{ $category }}
                        </a>
                    @endforeach
                </ul>
            </div>
            <a href="/authors" class="col text-nowrap text-decoration-none text-black">Writers</a>
            <a href="/about" class="col text-nowrap text-decoration-none text-black">About Us</a>
            <a href="/popular/1" class="col text-nowrap text-decoration-none text-black">Popular</a>
        </div>
    </div>
</nav>
<style>
    .navbar-container {
        border-bottom: 1px solid #eeeeee;
    }

    .navbar-links {
        a:hover {
            opacity: 80%;
        }

        a {
            transition: all 75ms;
            cursor: pointer;
        }
    }

    .navbar__dropdown {
        z-index: 10;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        width: 15rem;
        height: fit-content;
        top: 2rem;
        background: white;
        border: 1px solid #e4e4e4;
        border-radius: 0.5rem;
        box-shadow: 0 0 10px 1px #0000000d;
        padding: 0.5rem;
        opacity: 0%;
        visibility: hidden;
        scale: 95%;
        transform-origin: center;



        transition: all 100ms;

        &>a {
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 0.25rem;
        }

        &>a:hover,
        &>a.selected {
            background: #f5f5f5;
        }

        &.show {
            opacity: 100%;
            visibility: visible;
            scale: 100%;
        }
    }
</style>
<script>
    const trigger = document.querySelector(".category-cta");
    const dropdownContent = document.querySelector(".navbar__dropdown");
    trigger.addEventListener("click", () => {
        console.log(dropdownContent)
        dropdownContent.classList.toggle("show");
    });
</script>
