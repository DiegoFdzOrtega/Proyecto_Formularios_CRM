let aiData = JSON.parse(localStorage.getItem('apex_v11_data')) || [{ input: "hola", output: "i0" }];
let aiRes = JSON.parse(localStorage.getItem('apex_v11_res')) || { "i0": "¡Hola Diego! Sistema operativo listo." };
let lastInput = "";
const net = new brain.NeuralNetwork();

function updateUI() {
    const list = document.getElementById('memory-list');
    if (!list) return;
    list.innerHTML = aiData.map(d => `
        <div class="memory-item">
            <div style="color: #94a3b8; margin-bottom: 4px">USER: ${d.input}</div>
            <div style="color: #38bdf8">BOT: ${aiRes[d.output]}</div>
        </div>
    `).join('');
}

function train() {
    const vocab = Array.from(new Set(aiData.flatMap(d => d.input.split(' '))));
    const dataset = aiData.map(d => {
        const vector = new Array(vocab.length).fill(0);
        d.input.split(' ').forEach(w => { if(vocab.indexOf(w) !== -1) vector[vocab.indexOf(w)] = 1; });
        return { input: vector, output: { [d.output]: 1 } };
    });

    net.train(dataset, { iterations: 150 });
    localStorage.setItem('apex_v11_data', JSON.stringify(aiData));
    localStorage.setItem('apex_v11_res', JSON.stringify(aiRes));
    updateUI();
}

function enviarMensaje() {
    const input = document.getElementById('userInput');
    const text = input.value.trim().toLowerCase();
    if (!text) return;

    addMsg(input.value, 'user');
    input.value = "";

    if (lastInput !== "") {
        const id = "i" + Date.now();
        aiData.push({ input: lastInput, output: id });
        aiRes[id] = text;
        lastInput = "";
        addMsg("🧠 Memoria actualizada con éxito.", "bot");
        train();
        return;
    }

    // Respuesta
    const vocab = Array.from(new Set(aiData.flatMap(d => d.input.split(' '))));
    const vector = new Array(vocab.length).fill(0);
    let match = false;
    text.split(' ').forEach(w => { if(vocab.indexOf(w) !== -1) { vector[vocab.indexOf(w)] = 1; match = true; } });

    if (!match) {
        lastInput = text;
        addMsg("No reconozco esa entrada. ¿Qué debería responder?", "bot");
    } else {
        const res = net.run(vector);
        let max = 0; let intent = null;
        for (let i in res) { if (res[i] > max) { max = res[i]; intent = i; } }
        addMsg(aiRes[intent], "bot");
    }
}

function addMsg(t, s) {
    const win = document.getElementById('chat-window');
    const d = document.createElement('div');
    d.className = `msg ${s}`;
    d.innerText = t;
    win.appendChild(d);
    win.scrollTop = win.scrollHeight;
}

function limpiarMemoria() {
    localStorage.clear();
    location.reload();
}

window.onload = () => { train(); };