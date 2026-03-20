let n = prompt("введіть число для обчислення факторіалу:");
n = Number(n);

let factorial = 1;

let i = 1;

while (i <= n) {
    factorial *= i;
    i++;          
}

console.log(`факторіал числа ${n} (${n}!) дорівнює: ${factorial}`);