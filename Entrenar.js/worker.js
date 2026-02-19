// Importamos la librería dentro del worker
importScripts('https://unpkg.com/brain.js');

const net = new brain.NeuralNetwork();

// Escuchamos cuando el script principal nos manda datos
onmessage = function(e) {
    const { trainingData, iterations } = e.data;
    
    // Entrenamos en segundo plano
    net.train(trainingData, {
        iterations: iterations,
        errorThresh: 0.01
    });

    // Devolvemos el modelo ya entrenado al script principal
    postMessage({ status: 'done', model: net.toJSON() });
};