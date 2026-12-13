<?php
//this file has the database functions for the workout page

//returns every wotkout for the list, in alphabetical order
function getWorkouts(PDO $pdo):array
{
    $sql='SELECT workout_id,workout_name,duration_minutes FROM workout ORDER BY workout_name';
    return $pdo->query($sql)->fetchAll();
    
}
//returns 1 workout , or null if that ID doesn't exist(so page can show an error)
function getWorkoutById(PDO $pdo, $workoutId):?array
{
    $sql='SELECT workout_id,
    workout_name,
    duration_minutes 
    FROM workout
     WHERE workout_id=:workout_id';
    $statement = $pdo->prepare($sql);
    $statement->execute(['workout_id' => $workoutId]);
    $workout=$statement->fetch();

    if ($workout == false) {
        return null;

    }
    return $workout;
}
//return exercises in 1 workout , in the order she should do them
function getWorkoutExercises(PDO $pdo, int $workoutId):array
{   // JOIN as workout_exercise only holds the IDs, order , sets and timings
// this needs to be joined with the name and instructions in exercise table
    $sql='SELECT exercise.exercise_name,
    exercise.instructions,
    workout_exercise.sets,
    workout_exercise.reps,
    workout_exercise.duration_seconds,
    workout_exercise.rest_seconds 
    FROM workout_exercise 
    INNER JOIN exercise
    ON workout_exercise.exercise_id=exercise.exercise_id 
    WHERE workout_exercise.workout_id=:workout_id 
    ORDER BY workout_exercise.exercise_order ';

    $statement=$pdo->prepare($sql);
    $statement->execute(['workout_id'=>$workoutId]);
    return $statement->fetchAll();

}
//checks if this workout is already logged for the date
// so user can only earn XP for it once a day
function hasCompletedToday(PDO $pdo, int $workoutId, string $date):bool
{
    $sql='SELECT COUNT(*) FROM workout_log WHERE workout_id=:workout_id AND date_completed=:date_completed';
    $statement=$pdo->prepare($sql);
    $statement->execute(['workout_id'=>$workoutId,'date_completed'=>$date]);
    return $statement->fetchColumn()>0;

}
//saves a completed workout with XP user earned
function logWorkout(PDO $pdo, int $workoutId, string $date, int $xp): void
{
    $sql='INSERT INTO workout_log(workout_id, date_completed, xp_earned)
     VALUES (:workout_id,:date_completed,:xp_earned)';
    $statement=$pdo->prepare($sql);
    $statement->execute([
        'workout_id'=>$workoutId,
    'date_completed'=>$date,
    'xp_earned'=>$xp
    ]);

}
