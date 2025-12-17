// ✅ Shkarko tabelën si Excel
function exportTableToExcel(tableID, filename = 'excel_data.xlsx') {
    let table = document.getElementById(tableID);
    let wb = XLSX.utils.table_to_book(table, { sheet: "Sheet1" });
    XLSX.writeFile(wb, filename);
}


// ✅ Ngarko Excel dhe vendos të dhënat në tabelë
function importExcel(event) {
    const file = event.target.files[0];
    const reader = new FileReader();

    reader.onload = function (e) {
        const data = new Uint8Array(e.target.result);
        const workbook = XLSX.read(data, { type: 'array' });

        const sheetName = workbook.SheetNames[0];
        const worksheet = workbook.Sheets[sheetName];
        const jsonData = XLSX.utils.sheet_to_json(worksheet, { header: 1 });

        let table = document.getElementById('tabela');
        table.innerHTML = ""; // Fshi rreshtat ekzistues

        // Vendos rreshtat e Excel-it
        jsonData.forEach(function (row, index) {
            let tr = document.createElement('tr');
            row.forEach(function (cell) {
                let td = document.createElement(index === 0 ? 'th' : 'td');
                td.innerHTML = cell;
                tr.appendChild(td);
            });
            table.appendChild(tr);
        });
    };

    reader.readAsArrayBuffer(file);
}
