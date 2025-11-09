<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use Faker\Factory as Faker;

class CourseSeeder extends Seeder
{
    private function createFakeImageUrl() {
      $faker = Faker::create();
      return "https://picsum.photos/800/800?random={$faker->numberBetween(0, 20000)}";;
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      $faker = Faker::create();
        $data = [
          [
            "name" => "Ria",
            "specialization" => "Data Science Specialist",
            "imageURL" => $this->createFakeImageUrl(),
            "courses" => [
              [
                "name" => "Machine Learning",
                "description" => $faker->paragraph(200),
                "imageURL" => $this->createFakeImageUrl(),
                "category" => "Data Science",
              ],
              [
                "name" => "Deep Learning",
                "description" => $faker->paragraph(200),
                "imageURL" => $this->createFakeImageUrl(),
                "category" => "Data Science",
              ],
            ],
          ],
          [
            "name" => "Anton",
            "specialization" => "Generalist",
            "imageURL" => $this->createFakeImageUrl(),
            "courses" => [
              [
                "name" => "Natural Language Processing",
                "description" => $faker->paragraph(200),
                "category" => "Data Science",
                "imageURL" => $this->createFakeImageUrl(),
              ],
              [
                "name" => "Software Security",
                "description" => $faker->paragraph(200),
                "category" => "Network Security",
                "imageURL" => $this->createFakeImageUrl(),
              ],
            ],
          ],
          [
            "name" => "Rena",
            "specialization" => "Network Security Specialist",
            "imageURL" => $this->createFakeImageUrl(),
            "courses" => [
              [
                "name" => "Network Administration",
                "description" => $faker->paragraph(200),
                "category" => "Network Security",
                "imageURL" => $this->createFakeImageUrl(),
              ],
              [
                "name" => "Popular Network Technology",
                "description" => $faker->paragraph(200),
                "category" => "Network Security",
                "imageURL" => $this->createFakeImageUrl(),
              ],
            ],
          ],
        ];

        foreach($data as $author) {
          // Create author
          $createdAuthor = Author::create([
            "name" => $author["name"],
            "specialization" => $author["specialization"],
            "imageURL" => $author["imageURL"],
          ]);

          $this->command->info("Created Author {$author["name"]}");

          foreach($author["courses"] as $course) {
            Course::create([
              "name" => $course["name"],
              "description" => $course["description"],
              "category" => $course["category"],
              "author_id" => $createdAuthor["id"],
              "imageURL" => $course["imageURL"],
            ]);

            $this->command->info("> Created Course {$course["name"]}");
          }
        };
    }
}
