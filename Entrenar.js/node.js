const natural = require('natural');
// Creamos el clasificador (Nuestra IA inicial)
const classifier = new natural.BayesClassifier();

// --- PASO 2: ENTRENAR IA ---
// Le damos ejemplos de frases y su etiqueta (label)
classifier.addDocument('hola que tal', 'saludo');
classifier.addDocument('buenos dias como vas', 'saludo');
classifier.addDocument('ey hola', 'saludo');

classifier.addDocument('cuanto cuesta el saco de boxeo', 'ventas');
classifier.addDocument('precio de los guantes', 'ventas');
classifier.addDocument('comprar vendas baratas', 'ventas');

classifier.addDocument('adios nos vemos', 'despedida');
classifier.addDocument('hasta luego gracias', 'despedida');

// La IA empieza a buscar patrones en las palabras
classifier.train();

// --- PASO 3: PROBAR IA ---
console.log(classifier.classify('Dime el coste de los guantes')); 
// Resultado esperado: "ventas"