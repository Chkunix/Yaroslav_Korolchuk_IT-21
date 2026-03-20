let n = prompt("Введіть число n:");

n = Number(n);

console.log(`Парні числа від 2 до ${n}:`);

for (let i = 2; i <= n; i += 2) {
    console.log(i);
}