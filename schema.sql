/* this creates 6 tables. it is run in phpMyAdmin first, and then sample_data.sql*/

/*stores the fixed list of Indian foods, one row per food
calories are stored once here , not in food_log*/
CREATE TABLE food ( /* makes a new table called food
the food list*/
    food_id INT AUTO_INCREMENT PRIMARY KEY,
    /* database numbers new rows itself (no need to type ID)*/
    food_name VARCHAR(80) NOT NULL,
    /* takes up to 80 characters and it must have a value(can't be left empty)*/
    calories_per_serving DECIMAL(7,2) NOT NULL CHECK (calories_per_serving >= 0),
    /* 7 digits, 2 decimal places , decimal as calories dont have to be whole numbers, and check stops a negative value ever being saved*/
    serving_size VARCHAR(40) NOT NULL,
    /*required text, as it describes a portion she recognises*/
    category VARCHAR(30)
);
/*stores each workout's name and length(time)*/
CREATE TABLE workout(
    workout_id INT AUTO_INCREMENT PRIMARY KEY,
    workout_name VARCHAR(60) NOT NULL,
    duration_minutes INT NOT NULL CHECK(duration_minutes>0) 
    /* the CHECK means a workout must last more than 0 minutes*/
);
/*each exercise is stored once, so the same exercise can be reused in many workouts*/
CREATE TABLE exercise(
    exercise_id INT AUTO_INCREMENT PRIMARY KEY,
    exercise_name VARCHAR(60) NOT NULL,
    instructions TEXT NOT NULL,
    /*required as TEXT as instructions can be long*/
    target_area VARCHAR(40) 
);
/*junction table , as workout and exercise are many-to-many. a workout has many exercises , and an exercise has many workout*/
CREATE TABLE workout_exercise(
    /*which exercises are in which workouts(junction table)*/
    workout_id INT NOT NULL,
    exercise_id INT NOT NULL,
    exercise_order INT NOT NULL CHECK(exercise_order>0),
    /*the order the exercises are shown on the page*/
    sets INT NOT NULL CHECK(sets>0),
    reps INT CHECK(reps>0),
    duration_seconds INT CHECK(duration_seconds>0),
    rest_seconds INT CHECK(rest_seconds>=0),
    /* as some exercises have no rest*/
    PRIMARY KEY(workout_id,exercise_id),
     /*composite primary key , so the same exercise can't be in the same workout twice*/
    FOREIGN KEY(workout_id) REFERENCES workout(workout_id),
    FOREIGN KEY(exercise_id) REFERENCES exercise(exercise_id)
    /* each row must point to a real workout and a real exercise*/
);
/*one row each time she completes a workout*/
CREATE TABLE workoutlog(
    workout_log_id INT AUTO_INCREMENT PRIMARY KEY,
    workout_id INT NOT NULL,
    date_completed DATE NOT NULL,
    xp_earned INT NOT NULL CHECK(xp_earned>=0),
    /*if XP per workout ever changes , her old records still show what she actually earned*/
    FOREIGN KEY (workout_id)REFERENCES workout(workout_id),
    /*it must be a real workout*/
    UNIQUE(workout_id,date_completed)
    /*the database itself stops the same workout being logged twice in one day*/
);

/*one row each time food is logged. stored which food, how many servings and data*/
CREATE TABLE foodlog(
    food_log_id INT AUTO_INCREMENT PRIMARY KEY,
    food_id INT NOT NULL,
    quantity DECIMAL(6,2) NOT NULL CHECK(quantity>0),
    /*decimal to log half servings , and check stops negative amounts*/
    date_logged DATE NOT NULL,
    FOREIGN KEY (food_id) REFERENCES food(food_id)
    /*food must exist*/
);
