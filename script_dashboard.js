let incomeCategories = [
  { name: 'Salary', amount: 100 },
  { name: 'Bank Interest', amount: 200 },
  { name: 'Allegro Sales', amount: 500 },
  { name: 'Other', amount: 200 }
];

let expenseCategories = [
  { name: 'Food', amount: 800 },
  { name: 'Housing', amount: 1200 },
  { name: 'Transport', amount: 150 },
  { name: 'Telecommunication', amount: 60 },
  { name: 'Healthcare', amount: 100 },
  { name: 'Clothing', amount: 80 },
  { name: 'Hygiene', amount: 50 },
  { name: 'Children', amount: 200 },
  { name: 'Entertainment', amount: 120 },
  { name: 'Trip', amount: 300 },
  { name: 'Training', amount: 150 },
  { name: 'Books', amount: 70 },
  { name: 'Savings', amount: 500 },
  { name: 'Retirement', amount: 200 },
  { name: 'Debt Repayment', amount: 400 },
  { name: 'Donation', amount: 50 },
  { name: 'Other Expenses', amount: 100 }
];

let periodSelect = document.getElementById('periodSelect');
let customDateModal = new bootstrap.Modal(document.getElementById('customDateModal'));

let balanceSection = document.getElementById('balanceText');
let dateInfo = document.createElement('p');
dateInfo.id = 'dateRangeText';
balanceSection.before(dateInfo);

function fillInTables() {
  let incomeTable = document.getElementById('incomeTable');
  let expenseTable = document.getElementById('expenseTable');
  incomeTable.innerHTML = '';
  expenseTable.innerHTML = '';

  for (let i = 0; i < incomeCategories.length; i++) {
    let item = incomeCategories[i];
    let row = document.createElement('tr');
    row.innerHTML = `<td>${item.name}</td><td>€${item.amount}</td>`;
    incomeTable.appendChild(row);
  }

  const sortedExpenses = [...expenseCategories].sort((a, b) => b.amount - a.amount);
  for (let i = 0; i < sortedExpenses.length; i++) {
    let item = sortedExpenses[i];
    let row = document.createElement('tr');
    row.innerHTML = `<td>${item.name}</td><td>€${item.amount}</td>`;
    expenseTable.appendChild(row);
  }
}

function fillInDataOnChart() {
  let ctx = document.getElementById('chartjs-pie').getContext('2d');
  let allLabels = incomeCategories.map(i => i.name).concat(expenseCategories.map(e => e.name));
  let allData = incomeCategories.map(i => i.amount).concat(expenseCategories.map(e => e.amount));
  let expensesColors = [
    '#FF1493', '#DB7093', '#E75480', '#FF82AB', '#FF77FF', '#FF66CC', '#FF99CC',
    '#FF66B2', '#FF33A6', '#FF3399', '#FF00AA', '#FF3399', '#FF66FF', '#FF00FF', '#FF99FF'
  ];
  let incomeColors = ['#20b2aa', '#008080', '#006666', '#009999'];
  let allColors = incomeColors.concat(expensesColors);

  if (window.myPieChart) window.myPieChart.destroy();
  window.myPieChart = new Chart(ctx, {
    type: 'pie',
    data: { labels: allLabels, datasets: [{ data: allData, backgroundColor: allColors, borderColor: '#fff', borderWidth: 1 }] },
    options: { responsive: true, plugins: { legend: { display: false } } }
  });
}

function updateBalance(period = periodSelect.value, customStart = null, customEnd = null) {
  let totalIncome = incomeCategories.reduce((sum, i) => sum + i.amount, 0);
  let totalExpense = expenseCategories.reduce((sum, e) => sum + e.amount, 0);
  let balance = totalIncome - totalExpense;
  let balanceText = document.getElementById('balanceText');
  let dateText = document.getElementById('dateRangeText');

  let startDate, endDate;
  const today = new Date();

  switch (period) {
    case 'currentMonth':
      startDate = new Date(today.getFullYear(), today.getMonth(), 1);
      endDate = new Date(today.getFullYear(), today.getMonth() + 1, 0);
      break;

    case 'previousMonth':
      startDate = new Date(today.getFullYear(), today.getMonth() - 1, 1);
      endDate = new Date(today.getFullYear(), today.getMonth(), 0);
      break;

    case 'currentYear':
      startDate = new Date(today.getFullYear(), 0, 1);
      endDate = new Date(today.getFullYear(), 11, 31);
      break;

    case 'custom':
      if (customStart && customEnd) {
        startDate = new Date(customStart);
        endDate = new Date(customEnd);
      } else {
        dateText.textContent = "Please select both start and end date.";
        return;
      }
      break;
  }

  let options = { year: 'numeric', month: 'short', day: '2-digit' };
  let periodStart = startDate.toLocaleDateString('en-GB', options);
  let periodEnd = endDate.toLocaleDateString('en-GB', options);
  dateText.innerHTML = `Balance from period: <strong>${periodStart}</strong> till <strong>${periodEnd}</strong>`;

  if (balance < 0) {
    balanceText.innerHTML = `Balance: €${balance.toFixed(2)} <br> Beware, you are in debt!`;
    balanceText.style.color = '#a01254ff';
  } else {
    balanceText.innerHTML = `Balance: €${balance.toFixed(2)} <br> Congratulations! You are managing finances well!`;
    balanceText.style.color = '#006600';
  }
}

periodSelect.addEventListener('change', () => {
  if (periodSelect.value === 'custom') {
    customDateModal.show();
  } else {
    fillInTables();
    fillInDataOnChart();
    updateBalance(periodSelect.value);
  }
});

document.getElementById('customDateForm').addEventListener('submit', function (e) {
  e.preventDefault();
  const start = document.getElementById('startDate').value;
  const end = document.getElementById('endDate').value;

  customDateModal.hide();
  fillInTables();
  fillInDataOnChart();
  updateBalance('custom', start, end);
});


fillInTables();
fillInDataOnChart();
updateBalance();
