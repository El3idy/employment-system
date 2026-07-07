<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Job;
use App\Models\Application;
use App\Models\EmployerProfile;
use App\Models\EmployeeProfile;
use App\Models\Message;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $employerRole = Role::firstOrCreate(['name' => 'employer']);
        $employeeRole = Role::firstOrCreate(['name' => 'employee']);

        $admin = User::firstOrCreate(['email' => 'admin@test.com'], ['name' => 'Admin Boss', 'password' => bcrypt('password')]);
        $admin->assignRole($adminRole);

        $mainEmployer = User::firstOrCreate(['email' => 'employer@test.com'], ['name' => 'Tech Corp', 'password' => bcrypt('password')]);
        $mainEmployer->assignRole($employerRole);
        EmployerProfile::firstOrCreate(['user_id' => $mainEmployer->id], ['company_name' => 'Tech Corp Inc.', 'about' => 'A great place to work.']);

        $mainEmployee = User::firstOrCreate(['email' => 'employee@test.com'], ['name' => 'John Doe', 'password' => bcrypt('password')]);
        $mainEmployee->assignRole($employeeRole);
        EmployeeProfile::firstOrCreate(['user_id' => $mainEmployee->id], ['bio' => 'Hardworking developer.', 'cv_path' => null]);

        $job1 = Job::create(['employer_id' => $mainEmployer->id, 'title' => 'Senior Laravel Developer', 'description' => $faker->paragraphs(3, true), 'location' => 'Remote', 'salary' => 90000]);
        $job2 = Job::create(['employer_id' => $mainEmployer->id, 'title' => 'Frontend Vue Engineer', 'description' => $faker->paragraphs(3, true), 'location' => 'New York', 'salary' => 85000]);
        $job3 = Job::create(['employer_id' => $mainEmployer->id, 'title' => 'Junior PHP Dev', 'description' => $faker->paragraphs(3, true), 'location' => 'London', 'salary' => 50000]);

        $app1 = Application::create(['job_id' => $job1->id, 'employee_id' => $mainEmployee->id, 'status' => 'pending']);
        Message::create(['application_id' => $app1->id, 'sender_id' => $mainEmployee->id, 'body' => 'I am very interested in this Senior role!']);

        $app2 = Application::create(['job_id' => $job2->id, 'employee_id' => $mainEmployee->id, 'status' => 'accepted']);
        Message::create(['application_id' => $app2->id, 'sender_id' => $mainEmployee->id, 'body' => 'Here is my portfolio for the Frontend role.']);
        Message::create(['application_id' => $app2->id, 'sender_id' => $mainEmployer->id, 'body' => 'Looks great! We would love to offer you the position.']);

        $app3 = Application::create(['job_id' => $job3->id, 'employee_id' => $mainEmployee->id, 'status' => 'rejected']);
        Message::create(['application_id' => $app3->id, 'sender_id' => $mainEmployer->id, 'body' => 'Unfortunately, we are moving forward with more senior candidates for this junior role.']);

        for ($i = 0; $i < 10; $i++) {
            $employer = User::create(['name' => $faker->company, 'email' => $faker->unique()->companyEmail, 'password' => bcrypt('password')]);
            $employer->assignRole($employerRole);

            EmployerProfile::create(['user_id' => $employer->id, 'company_name' => $employer->name . ' LLC', 'about' => $faker->paragraph]);

            for ($j = 0; $j < 3; $j++) {
                Job::create([
                    'employer_id' => $employer->id,
                    'title' => $faker->jobTitle,
                    'description' => $faker->paragraphs(3, true),
                    'location' => $faker->city,
                    'salary' => $faker->numberBetween(40000, 120000),
                ]);
            }
        }

        $employees = [];
        for ($i = 0; $i < 20; $i++) {
            $employee = User::create(['name' => $faker->name, 'email' => $faker->unique()->safeEmail, 'password' => bcrypt('password')]);
            $employee->assignRole($employeeRole);
            $employees[] = $employee;
            EmployeeProfile::create(['user_id' => $employee->id, 'bio' => $faker->paragraph, 'cv_path' => null]);
        }

        $jobs = Job::where('employer_id', '!=', $mainEmployer->id)->get(); 
        foreach ($employees as $employee) {
            $randomJobs = $jobs->random(2);
            foreach ($randomJobs as $job) {
                $application = Application::create([
                    'job_id' => $job->id,
                    'employee_id' => $employee->id,
                    'status' => $faker->randomElement(['pending', 'accepted', 'rejected'])
                ]);
                
                Message::create([
                    'application_id' => $application->id, 
                    'sender_id' => $employee->id, 
                    'body' => 'Hi, I would like to apply for ' . $job->title
                ]);
            }
        }
    }
}