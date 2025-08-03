<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ResultController extends Controller {
    /**
     * Display the result page.
     *
     * @return View View with result details
     */
    public function index() {
        $user        = Auth::user();
        $userDetails = $user ? $user->userDetail : null;

        $bmi                      = null;
        $bodyAge                  = null;
        $weightStatus             = null;
        $weightToChange           = null;
        $sleepDuration            = null;
        $recommendedSleepDuration = null;
        $sleepNeed                = null;
        $fluidIntake              = null;
        $normalFluidIntake        = null;
        $needToDrink              = null;

        if ($userDetails) {
            $age    = (int) $userDetails->age;
            $height = (double) $userDetails->height_ft * 30.48 + (double) $userDetails->height_in * 2.54;
            // return $height;
            $weight = (double) $userDetails->weight * 0.453592;
            // return $weight;

            $bmi     = $this->calculateBMI($height, $weight);
            $bodyAge = $this->calculateBodyAge($age, $bmi);

            $weightStatus = $this->getWeightStatus($bmi);
            if ($weightStatus === 'Underweight') {
                $weightToChange = $this->calculateWeightToChange($height, $weight, $bmi, 'gain');
            } elseif ($weightStatus === 'Overweight') {
                $weightToChange = $this->calculateWeightToChange($height, $weight, $bmi, 'lose');
            }

            $fluidIntakeAnswer = Answer::where('user_id', $user->id)
                ->whereHas('question', function ($query) {
                    $query->where('question', 'HOW MUCH WATER DO YOU DRINK DAILY?');
                })
                ->with('option')
                ->first();

            if ($fluidIntakeAnswer) {
                $fluidIntake       = $fluidIntakeAnswer->option;
                $normalFluidIntake = $this->calculateWaterIntake($weight);
                $needToDrink       = $this->calculateNeedToDrink($normalFluidIntake, $fluidIntake);
            }

            $sleepDurationAnswer = Answer::where('user_id', $user->id)
                ->whereHas('question', function ($query) {
                    $query->where('question', 'HOW MANY HOURS OF SLEEP DO YOU AVERAGE NIGHTLY?');
                })
                ->with('option')
                ->first();

            if ($sleepDurationAnswer) {
                $sleepDuration            = $sleepDurationAnswer->option;
                $recommendedSleepDuration = $this->getRecommendedSleepDuration($age);
                $sleepNeed                = $this->calculateSleepNeed($sleepDuration, $recommendedSleepDuration);
            }
        };
        $data = [
            'userDetails'              => $userDetails,
            'weightInKg'               => $weight,
            'bodyAge'                  => $bodyAge,
            'weightStatus'             => $weightStatus,
            'weightToChange'           => $weightToChange,
            'sleepDuration'            => $sleepDuration,
            'recommendedSleepDuration' => $recommendedSleepDuration,
            'sleepNeed'                => $sleepNeed,
            'fluidIntake'              => $fluidIntake,
            'normalFluidIntake'        => $normalFluidIntake,
            'needToDrink'              => $needToDrink,
        ];
        return view('frontend.layouts.result', compact('data'));
    }

    /**
     * Calculate BMI.
     *
     * @param  float  $height  Height in cm
     * @param  float  $weight  Weight in kg
     * @return float BMI value
     */
    private function calculateBMI($height, $weight) {
        if ($height == 0 || $weight == 0) {
            return 0;
        }
        return $weight / (($height / 100) * ($height / 100));
    }

    /**
     * Calculate body age based on BMI.
     *
     * @param  int  $age  User's age
     * @param  float  $bmi  User's BMI
     * @return int|null Body age
     */
    private function calculateBodyAge($age, $bmi) {
        if ($bmi < 18.5) {
            return $age + 1;
        } elseif ($bmi >= 25 && $bmi <= 29.9) {
            return $age + 2;
        } elseif ($bmi > 30) {
            return $age + 3;
        } elseif ($bmi >= 18.5 && $bmi <= 25) {
            return $age - 1;
        }
    }

    /**
     * Get weight status based on BMI.
     *
     * @param  float  $bmi  User's BMI
     * @return string Weight status
     */
    private function getWeightStatus($bmi) {
        if ($bmi < 18.5) {
            return 'Underweight';
        } elseif ($bmi >= 18.5 && $bmi <= 24.9) {
            return 'Healthy weight';
        } elseif ($bmi >= 25 && $bmi <= 29.9) {
            return 'Overweight';
        } else {
            return 'Obese';
        }
    }

    /**
     * Calculate weight to change based on BMI.
     *
     * @param  float  $height  User's height in cm
     * @param  float  $weight  User's weight in kg
     * @param  float  $bmi  User's BMI
     * @param  string  $action  Action to perform ('gain' or 'lose')
     * @return float|null Weight to change
     */
    private function calculateWeightToChange($height, $weight, $bmi, $action) {
        $healthyBMI = (18.5 + 24.9) / 2;

        $weightDifference = abs($bmi - $healthyBMI);

        $weightChange = $weightDifference * (($height / 100) * ($height / 100));

        if ($action === 'gain') {
            return $weightChange;
        } elseif ($action === 'lose') {
            return -$weightChange;
        }
    }

    /**
     * Get recommended sleep duration based on age.
     *
     * @param  int  $age  User's age
     * @return string Recommended sleep duration
     */
    private function getRecommendedSleepDuration($age) {
        if ($age >= 6 && $age <= 12) {
            return '9-12 hours';
        } elseif ($age >= 13 && $age <= 18) {
            return '8-10 hours';
        } elseif ($age >= 18 && $age <= 64) {
            return '7-9 hours';
        } elseif ($age >= 65) {
            return '7-8 hours';
        } else {
            return 'N/A';
        }
    }

    /**
     * Calculate sleep need based on actual and recommended sleep duration.
     *
     * @param  object  $actualSleep  Actual sleep duration (Option model instance)
     * @param  string  $recommendedSleep  Recommended sleep duration
     * @return float|null Sleep need
     */
    private function calculateSleepNeed($actualSleep, $recommendedSleep) {
        // Extract only the numeric part if actualSleep is "MORE THAN 8 HOURS"
        if ($actualSleep->option == 'More Than 8 Hours') {
            $actualSleep = 8;
        } else {
            $actualSleep = explode('-', $actualSleep->option);
            $actualSleep = array_map('intval', $actualSleep);
            $actualSleep = (array_sum($actualSleep)) / 2;
        }
        $recommendedSleep = explode('-', $recommendedSleep);
        $recommendedSleep = array_map('intval', $recommendedSleep);
        $recommendedSleep = (array_sum($recommendedSleep)) / 2;

        return abs($actualSleep - $recommendedSleep);
    }

    /**
     * Calculate recommended water intake based on weight.
     *
     * @param  float  $weight  User's weight in kg
     * @return float Normal fluid intake
     */
    private function calculateWaterIntake($weight) {
                                        // Daily Water Intake per kg (recommendation)
        $dailyWaterIntakePerKg = 0.030; // 30 milliliters per kilogram

        $waterIntake = $weight * $dailyWaterIntakePerKg;

        return $waterIntake;
    }

    /**
     * Calculate need to drink based on normal fluid intake and actual fluid intake.
     *
     * @param  float  $normalFluidIntake  Normal fluid intake
     * @param  object  $fluidIntake  Actual fluid intake (Option model instance)
     * @return float Need to drink
     */
    private function calculateNeedToDrink($normalFluidIntake, $fluidIntake) {
        $fluidIntake = (float) $fluidIntake->option;

        return $normalFluidIntake - $fluidIntake;
    }
}
