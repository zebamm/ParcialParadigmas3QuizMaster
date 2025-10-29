(() => {
    const questions = window.questionsData || [];
    const cfg = window.quizConfig || {};
    const total = questions.length;
    const timePerQuestion = parseInt(cfg.timePerQuestion, 10) || 20;
    const maxPointsPerQuestion = parseInt(cfg.maxPointsPerQuestion, 10) || 100;
    const difficulty = cfg.difficulty || 'facil';

    let current = 0;
    let score = 0;
    let timer = null;
    let remaining = timePerQuestion;
    const results = [];

    // DOM
    const scoreEl = document.getElementById('score');
    const currentEl = document.getElementById('current');
    const totalEl = document.getElementById('total');
    const timerEl = document.getElementById('timer');
    const qArea = document.getElementById('question-area');
    const nextBtn = document.getElementById('nextBtn');
    const controls = document.getElementById('controls');
    const resultArea = document.getElementById('result-area');

    if (totalEl) totalEl.textContent = total;

    function startTimer() {
        remaining = timePerQuestion;
        if (timerEl) timerEl.textContent = remaining;
        clearInterval(timer);
        timer = setInterval(() => {
            remaining--;
            if (timerEl) timerEl.textContent = remaining;
            if (remaining <= 0) {
                clearInterval(timer);
                handleTimeout();
            }
        }, 1000);
    }

    function renderQuestion(index) {
        if (currentEl) currentEl.textContent = index + 1;
        if (!qArea) return;

        qArea.innerHTML = '';

        const q = questions[index];
        const qBox = document.createElement('div');
        qBox.className = 'question-box';
        const qText = document.createElement('h3');
        qText.textContent = q.text;
        qBox.appendChild(qText);

        const opts = document.createElement('div');
        opts.className = 'options';
        q.options.forEach((opt, idx) => {
            const btn = document.createElement('button');
            btn.className = 'opt-btn';
            btn.type = 'button';
            btn.dataset.index = idx;
            btn.textContent = opt;
            btn.addEventListener('click', () => selectOption(idx, btn));
            opts.appendChild(btn);
        });

        qBox.appendChild(opts);
        qArea.appendChild(qBox);
        controls.classList.add('hidden');
        startTimer();
    }

    function selectOption(idx, btn) {
        clearInterval(timer);
        const q = questions[current];
        const correctIdx = q.answer;
        const isCorrect = idx === correctIdx;

        let pointsEarned = 0;
        if (isCorrect) {
            const ratio = Math.max(0, remaining) / timePerQuestion;
            pointsEarned = Math.round(maxPointsPerQuestion * ratio);
            score += pointsEarned;
            if (scoreEl) scoreEl.textContent = score;
            btn.classList.add('correct');
        } else {
            btn.classList.add('wrong');
            const optBtns = qArea.querySelectorAll('.opt-btn');
            optBtns.forEach(b => {
                if (parseInt(b.dataset.index, 10) === correctIdx) b.classList.add('correct');
            });
        }

        results.push({
            question: q.text,
            given: idx,
            correct: correctIdx,
            correctText: q.options[correctIdx],
            givenText: q.options[idx],
            isCorrect,
            points: pointsEarned,
            timeUsed: timePerQuestion - remaining
        });

        controls.classList.remove('hidden');
    }

    function handleTimeout() {
        const q = questions[current];
        const correctIdx = q.answer;
        const optBtns = qArea.querySelectorAll('.opt-btn');
        optBtns.forEach(b => {
            if (parseInt(b.dataset.index, 10) === correctIdx) b.classList.add('correct');
        });

        results.push({
            question: q.text,
            given: null,
            correct: correctIdx,
            correctText: q.options[correctIdx],
            givenText: null,
            isCorrect: false,
            points: 0,
            timeUsed: timePerQuestion
        });

        controls.classList.remove('hidden');
    }

    nextBtn.addEventListener('click', () => {
        current++;
        if (current < total) {
            renderQuestion(current);
        } else {
            finishQuiz();
        }
    });

    function finishQuiz() {
        qArea.innerHTML = '';
        controls.classList.add('hidden');
        if (timerEl) timerEl.textContent = 0;

        const summary = document.createElement('div');
        summary.className = 'summary';
        summary.innerHTML = `<h3>Resultado final</h3>
            <p>Puntaje total: <strong>${score}</strong></p>
            <p>Preguntas correctas: <strong>${results.filter(r=>r.isCorrect).length}/${total}</strong></p>
            <div style="margin:0.5rem 0;display:flex;gap:8px;align-items:center;">
                <label for="username" style="color:var(--muted-text-color)">Tu nombre (para el ranking):</label>
                <input id="username" type="text" placeholder="Nombre..." maxlength="50" style="padding:8px;border-radius:6px;border:1px solid #ddd;">
            </div>
            <div style="display:flex;gap:8px;margin-top:8px;">
              <button id="sendScore">Enviar resultado</button>
              <button id="retry">Volver a intentar</button>
            </div>
            <div id="detail"></div>
        `;
        resultArea.innerHTML = '';
        resultArea.appendChild(summary);
        resultArea.classList.remove('hidden');

        const detail = document.getElementById('detail');
        results.forEach((r, i) => {
            const p = document.createElement('div');
            p.className = 'detail-item';
            p.innerHTML = `<strong>Pregunta ${i+1}:</strong> ${r.question}
                <br>Tu respuesta: ${r.givenText ?? '<em>No respondido</em>'}
                <br>Correcta: ${r.correctText}
                <br>Puntos: ${r.points} - Tiempo usado: ${r.timeUsed}s
            `;
            detail.appendChild(p);
        });

        document.getElementById('retry').addEventListener('click', () => {
            window.location.reload();
        });

        document.getElementById('sendScore').addEventListener('click', () => {
            const usernameInput = document.getElementById('username');
            const username = usernameInput ? usernameInput.value.trim() : '';
            if (username === '') {
                if (!confirm('No ingresaste un nombre. ¿Deseas enviar como usuario anónimo?')) return;
            }
            sendScoreToServer(score, username);
        });
    }

    function sendScoreToServer(finalScore, username) {
        const form = new FormData();
        form.append('finalScore', finalScore);
        form.append('difficulty', difficulty);
        if (username) form.append('username', username);

        fetch('../scripts/save_score.php', { method: 'POST', body: form })
            .then(r => r.json())
            .then(j => {
                if (j && j.status === 'ok') {
                    alert('Resultado enviado. Puntaje: ' + j.score);
                    // opcional: redirigir a página de rankings
                    // window.location.href = 'rankings.php';
                } else if (j && j.error) {
                    alert('Error: ' + j.error);
                } else {
                    alert('Respuesta inesperada del servidor');
                }
            })
            .catch(() => alert('Error al enviar resultado'));
    }

    if (total > 0) renderQuestion(0);
})();