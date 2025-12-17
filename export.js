document.getElementById('exportBtn').addEventListener('click', function () {
    var tableID = 'tabela';
    var filename = 'raporti';

    var downloadLink;
    var dataType = 'application/vnd.ms-excel';
    var tableSelect = document.getElementById(tableID);
    var tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');

    filename = filename ? filename + '.xls' : 'excel_data.xls';
    downloadLink = document.createElement('a');
    document.body.appendChild(downloadLink);

    if (navigator.msSaveOrOpenBlob) {
        var blob = new Blob(['\ufeff', tableHTML], { type: dataType });
        navigator.msSaveOrOpenBlob(blob, filename);
    } else {
        downloadLink.href = 'data:' + dataType + ', ' + tableHTML;
        downloadLink.download = filename;
        downloadLink.click();
    }

    // Opsionale: bëj AJAX për të përditësuar deleted_at
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'mark_deleted.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.send('mark_deleted=1');

    setTimeout(function () { location.reload(); }, 1000);
});
