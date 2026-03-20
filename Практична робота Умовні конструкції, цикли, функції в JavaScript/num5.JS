const secret = Math.floor(Math.random() * 100) + 1;
let guess;

do {
    guess = +prompt("введіть число:");
    if (guess < secret) alert("загадане число більше");
    else if (guess > secret) alert("загадане число менше");
    else if (guess === secret) alert("вітаємо! Ви вгадали число!");
} while (guess !== secret);