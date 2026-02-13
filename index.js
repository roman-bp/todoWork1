fetch('/api/jobs_get.php')
  .then(response => response.json())
  .then(data => {

    const classes = {};

    data.forEach(job => {
      const className = job.class || 'Без розділу';

      if (!classes[className]) {
        classes[className] = [];
      }

      classes[className].push(job);
    });

    const container = document.getElementById('classes-container');
    container.innerHTML = '';

    Object.keys(classes).forEach(className => {
      const classLink = document.createElement('a');
      classLink.href = `class.html?class=${encodeURIComponent(className)}`;
      classLink.textContent = className;
      classLink.className = 'class-link';
      container.appendChild(classLink);
    });

    if (Object.keys(classes).length === 0) {
      container.innerHTML = 'Поки немає обʼєктів';
    }
  })
  .catch(error => {
    console.error('Помилка:', error);
    document.getElementById('classes-container').innerHTML = 'Помилка підключення';
  });
