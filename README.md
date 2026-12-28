# dcit201-assignment2-php--22464700-2
## Question 1: Encapsulation

### private and readonly
private controls where a property can be used: only code inside the class can
read or change it. readonly controls how often it can be set: it is given a
value once, inside the class, and cannot be changed after that.

### Why $studentId is public readonly
Other code needs to read the student ID, so it is public. It must never change
once the record is created, so it is readonly.

### Why $scores is private
Scores change when courses are added, so the array cannot be readonly. It is
private so that scores can only be added through addScore(), which checks the
course code, the score range and duplicates.