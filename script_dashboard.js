let incomeCategories = window.dashboardData.incomes.map(item => ({
    name: item.category,
    amount: parseFloat(item.amount)
}));

let expenseCategories = window.dashboardData.expenses.map(item => ({
    name: item.category,
    amount: parseFloat(item.amount)
}));

let periodSelect = document.getElementById('periodSelect');
let customDateModal = new bootstrap.Modal(document.getElementById('customDateModal'));
let periodForm = document.getElementById('periodForm');

let balanceSection = document.getElementById('balanceText');
let dateInfo = document.createElement('p');
dateInfo.id = 'dateRangeText';
balanceSection.before(dateInfo);

function fillInTables() {
  let incomeTable = document.getElementById('incomeTable');
  let expenseTable = document.getElementById('expenseTable');
  incomeTable.innerHTML = '';
  expenseTable.innerHTML = '';

  if (incomeCategories.length === 0) {
    let row = document.createElement('tr');
    row.innerHTML = '<td colspan="2" class="text-center">No income data for this period</td>';
    incomeTable.appendChild(row);
  } else {
    for (let i = 0; i < incomeCategories.length; i++) {
      let item = incomeCategories[i];
      let row = document.createElement('tr');
      row.innerHTML = `<td>${item.name}</td><td>€${item.amount.toFixed(2)}</td>`;
      incomeTable.appendChild(row);
    }
  }

  if (expenseCategories.length === 0) {
    let row = document.createElement('tr');
    row.innerHTML = '<td colspan="2" class="text-center">No expense data for this period</td>';
    expenseTable.appendChild(row);
  } else {
    const sortedExpenses = [...expenseCategories].sort((a, b) => b.amount - a.amount);
    for (let i = 0; i < sortedExpenses.length; i++) {
      let item = sortedExpenses[i];
      let row = document.createElement('tr');
      row.innerHTML = `<td>${item.name}</td><td>€${item.amount.toFixed(2)}</td>`;
      expenseTable.appendChild(row);
    }
  }
}

function fillInDataOnChart() {
  let ctx = document.getElementById('chartjs-pie').getContext('2d');
  
  if (incomeCategories.length === 0 && expenseCategories.length === 0) {
    if (window.myPieChart) window.myPieChart.destroy();
    ctx.fillStyle = '#999';
    ctx.font = '20px Arial';
    ctx.textAlign = 'center';
    ctx.fillText('No data for this period', ctx.canvas.width / 2, ctx.canvas.height / 2);
    return;
  }
  
  let allLabels = [];
  let allData = [];
  let allColors = [];
  
  let incomeColors = ['#20b2aa', '#008080', '#006666', '#009999', '#00CED1', '#40E0D0', '#48D1CC', '#5F9EA0'];
  
  for (let i = 0; i < incomeCategories.length; i++) {
    allLabels.push(incomeCategories[i].name);
    allData.push(incomeCategories[i].amount);
    allColors.push(incomeColors[i % incomeColors.length]);
  }
  
  let expensesColors = [
    '#FF1493', '#DB7093', '#E75480', '#FF82AB', '#FF77FF', '#FF66CC', '#FF99CC',
    '#FF66B2', '#FF33A6', '#FF3399', '#FF00AA', '#C71585', '#FF66FF', '#FF00FF', 
    '#FF99FF', '#FFB6C1', '#FFC0CB'
  ];
  
  for (let i = 0; i < expenseCategories.length; i++) {
    allLabels.push(expenseCategories[i].name);
    allData.push(expenseCategories[i].amount);
    allColors.push(expensesColors[i % expensesColors.length]);
  }

  if (window.myPieChart) window.myPieChart.destroy();
  window.myPieChart = new Chart(ctx, {
    type: 'pie',
    data: { 
      labels: allLabels, 
      datasets: [{ 
        data: allData, 
        backgroundColor: allColors, 
        borderColor: '#fff', 
        borderWidth: 1 
      }] 
    },
    options: { 
      responsive: true, 
      plugins: { 
        legend: { display: false } 
      } 
    }
  });
}

function updateBalance() {
  let totalIncome = incomeCategories.reduce((sum, i) => sum + i.amount, 0);
  let totalExpense = expenseCategories.reduce((sum, e) => sum + e.amount, 0);
  let balance = totalIncome - totalExpense;
  let balanceText = document.getElementById('balanceText');
  let dateText = document.getElementById('dateRangeText');

  let dateBegin = new Date(window.dashboardData.dateBegin);
  let dateEnd = new Date(window.dashboardData.dateEnd);
  
  let options = { year: 'numeric', month: 'short', day: '2-digit' };
  let periodStart = dateBegin.toLocaleDateString('en-GB', options);
  let periodEnd = dateEnd.toLocaleDateString('en-GB', options);
  dateText.innerHTML = `Balance from period: <strong>${periodStart}</strong> till <strong>${periodEnd}</strong>`;

  if (balance < 0) {
    balanceText.innerHTML = `Balance: €${balance.toFixed(2)} <br> Beware, you are in debt!`;
    balanceText.style.color = '#a01254ff';
  } else {
    balanceText.innerHTML = `Balance: €${balance.toFixed(2)} <br> Congratulations! You are managing finances well!`;
    balanceText.style.color = '#006600';
  }
}

periodSelect.addEventListener('change', function() {
  if (this.value === 'custom') {
    customDateModal.show();
  } else {
    periodForm.submit();
  }
});

fillInTables();
fillInDataOnChart();
updateBalance();