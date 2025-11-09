<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Course;
use Illuminate\Http\Request;

class AppController extends Controller
{
    private function formatCourseData($courses) {
      return $courses->map(function($c) {
        return (object)[
          "name" => $c["name"],
          "description" => $c["description"],
          "created_at" => $c["created_at"],
          "imageURL" => $c["imageURL"],
          "category" => $c["category"],
          "id" => $c["id"],
          "author" => $c["author"]["name"],
        ];
      })->toArray();
    }
    //
    public function home() {
      $courses = Course::all();
      return view("app.home", compact("courses"));
    }


    public function courses($category) {
      if(!$category) {
        return redirect()->route("home");
      }

      $courses = Course::with("author")->where("category", $category)->get();
      $formattedData = $this->formatCourseData($courses);

      return view("app.courses", compact("category"))->with("courses", $formattedData);
    }

    public function detail($courseId) {
      if(!$courseId) {
        return redirect()->route("home");
      }
      $course = Course::with("author")->where("id", $courseId)->get();
      $formattedData = (object)[
        "name" => $course[0]["name"],
        "description" => $course[0]["description"],
        "imageURL" => $course[0]["imageURL"],
        "created_at" => $course[0]["created_at"],
        "category" => $course[0]["category"],
        "id" => $course[0]["id"],
        "author" => $course[0]["author"]["name"],
      ];

      return view("app.detail")->with("course", $formattedData);
    }

    public function authors() {
      $authors = Author::all();
      return view("app.authors", compact("authors"));
    }

    public function authorsDetail($id) {
      $author = Author::where("id", $id)->get();
      $courses = Course::where("author_id", $author[0]["id"])->get();

      $formattedData = $this->formatCourseData($courses);
      return view("app.author_details")
        ->with("courses", $formattedData)
        ->with("author", $author[0]);
    }

    public function popular($page) {
      $courses = Course::with("author")->simplePaginate(3);
      $courses->getCollection()->transform(function ($c) {
        return (object) [
          "name" => $c["name"],
          "description" => $c["description"],
          "created_at" => $c["created_at"],
          "imageURL" => $c["imageURL"],
          "category" => $c["category"],
          "id" => $c["id"],
          "author" => $c["author"]["name"],
        ];
      });
      return view("app.popular")->with("courses", $courses);
    }
}
