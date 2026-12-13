<?php
//every page loads this file through db.php
//using named Constants means a value

//Database settings
const DB_HOST = 'localhost';//database runs on the same laptop, through XAMPP
const DB_NAME = 'fitbeyond50'; //database made by schema.sql
const DB_USER = 'root'; //runs on her laptop
const DB_PASSWORD = '';

//App settings
const USER_NAME='Sejal';//her name shown on home page

const TIMEZONE='Europe/London';//uk time, so today is the right date
const XP_PER_WORKOUT= 50; //XP earned for each completed workout
const MAX_QUANTITY = 10; //most servings she can log at once


const MAX_EDIT_DISTANCE = 2;   // how many spelling mistakes are allowed
const MIN_FUZZY_LENGTH = 3;    // shorter searches are too vague to guess from

date_defaut_timezone_set(TIMEZONE);
//uses UK time for every date in the app