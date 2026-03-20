let a = prompt("Введіть перше число:");
let b = prompt("Введіть друге число:");
let operation = prompt("Введіть операцію (+, -, *, /):");

a = Number(a);
b = Number(b);

let result;

switch (operation) {
    case "+":
        result = a + b;
        break;
    case "-":
        result = a - b;
        break;
    case "*":
        result = a * b;
        break;
    case "/":
        result = a / b;
        break;
    default: result = "Введіть правильне числове значення"
}

alert(result);