const ladoA = 10;
const ladoB = 20;
const ladoC = 30;

const tipos = {
    1: "Equilatero",
    2: "Isosceles",
    3: "Escaleno"
};

const lados = new Set([
    ladoA, ladoB, ladoC
]);

// let tipoDeTriangulo = "Isósceles" 

// if (ladoA === ladoB && ladoB === ladoC) {
//     tipoDeTriangulo = "Equilátero";
// } else if (
//     ladoA !== ladoB 
//     && ladoB !== ladoC
//     && ladoC !== ladoA 
// ) {
//     tipoDeTriangulo = "Escaleno";
// }


console.log(
    `O triangulo é ${tipos[lados.size]}`
);