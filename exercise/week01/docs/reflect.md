# Reflect Week 1 – _Dive into the Matrix_

## Answers

### How did you model the submarine’s horizontal and vertical movement in code?

I've modeled the submarine's movements with two variables, one for advance and the other for depth.
Depending on the keyword, these are incremented or decremented by the indicated number.

### What part of the input processing was trickiest for you? Did your solution feel robust?

Separating each line, then each word to determine the keyword and its value was the most tedious.
It's not the most reliable solution over time, because if other types of keyword are added, they won't be managed.

### What did you learn about your debugging process? What signs do you look for?

I added displays to understand the results of my variables with echo and var_dump, and modified my code according to the results of these and the test.
I also took into account errors in the terminal.

### How clearly did the code reflect the real-world behavior of the system (e.g., submarine movement)? What terms or structures could you improve to make the business intent of the logic more explicit?

Each keyword mean clearly an instruction.
I could have separate my readInstructions function of the test file, create a class with several methods like moveForward, dive and surface.
