/*
   Licensed to the Apache Software Foundation (ASF) under one or more
   contributor license agreements.  See the NOTICE file distributed with
   this work for additional information regarding copyright ownership.
   The ASF licenses this file to You under the Apache License, Version 2.0
   (the "License"); you may not use this file except in compliance with
   the License.  You may obtain a copy of the License at

       http://www.apache.org/licenses/LICENSE-2.0

   Unless required by applicable law or agreed to in writing, software
   distributed under the License is distributed on an "AS IS" BASIS,
   WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
   See the License for the specific language governing permissions and
   limitations under the License.
*/
var showControllersOnly = false;
var seriesFilter = "";
var filtersOnlySampleSeries = true;

/*
 * Add header in statistics table to group metrics by category
 * format
 *
 */
function summaryTableHeader(header) {
    var newRow = header.insertRow(-1);
    newRow.className = "tablesorter-no-sort";
    var cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 1;
    cell.innerHTML = "Requests";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 3;
    cell.innerHTML = "Executions";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 7;
    cell.innerHTML = "Response Times (ms)";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 1;
    cell.innerHTML = "Throughput";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 2;
    cell.innerHTML = "Network (KB/sec)";
    newRow.appendChild(cell);
}

/*
 * Populates the table identified by id parameter with the specified data and
 * format
 *
 */
function createTable(table, info, formatter, defaultSorts, seriesIndex, headerCreator) {
    var tableRef = table[0];

    // Create header and populate it with data.titles array
    var header = tableRef.createTHead();

    // Call callback is available
    if(headerCreator) {
        headerCreator(header);
    }

    var newRow = header.insertRow(-1);
    for (var index = 0; index < info.titles.length; index++) {
        var cell = document.createElement('th');
        cell.innerHTML = info.titles[index];
        newRow.appendChild(cell);
    }

    var tBody;

    // Create overall body if defined
    if(info.overall){
        tBody = document.createElement('tbody');
        tBody.className = "tablesorter-no-sort";
        tableRef.appendChild(tBody);
        var newRow = tBody.insertRow(-1);
        var data = info.overall.data;
        for(var index=0;index < data.length; index++){
            var cell = newRow.insertCell(-1);
            cell.innerHTML = formatter ? formatter(index, data[index]): data[index];
        }
    }

    // Create regular body
    tBody = document.createElement('tbody');
    tableRef.appendChild(tBody);

    var regexp;
    if(seriesFilter) {
        regexp = new RegExp(seriesFilter, 'i');
    }
    // Populate body with data.items array
    for(var index=0; index < info.items.length; index++){
        var item = info.items[index];
        if((!regexp || filtersOnlySampleSeries && !info.supportsControllersDiscrimination || regexp.test(item.data[seriesIndex]))
                &&
                (!showControllersOnly || !info.supportsControllersDiscrimination || item.isController)){
            if(item.data.length > 0) {
                var newRow = tBody.insertRow(-1);
                for(var col=0; col < item.data.length; col++){
                    var cell = newRow.insertCell(-1);
                    cell.innerHTML = formatter ? formatter(col, item.data[col]) : item.data[col];
                }
            }
        }
    }

    // Add support of columns sort
    table.tablesorter({sortList : defaultSorts});
}

$(document).ready(function() {

    // Customize table sorter default options
    $.extend( $.tablesorter.defaults, {
        theme: 'blue',
        cssInfoBlock: "tablesorter-no-sort",
        widthFixed: true,
        widgets: ['zebra']
    });

    var data = {"OkPercent": 100.0, "KoPercent": 0.0};
    var dataset = [
        {
            "label" : "FAIL",
            "data" : data.KoPercent,
            "color" : "#FF6347"
        },
        {
            "label" : "PASS",
            "data" : data.OkPercent,
            "color" : "#9ACD32"
        }];
    $.plot($("#flot-requests-summary"), dataset, {
        series : {
            pie : {
                show : true,
                radius : 1,
                label : {
                    show : true,
                    radius : 3 / 4,
                    formatter : function(label, series) {
                        return '<div style="font-size:8pt;text-align:center;padding:2px;color:white;">'
                            + label
                            + '<br/>'
                            + Math.round10(series.percent, -2)
                            + '%</div>';
                    },
                    background : {
                        opacity : 0.5,
                        color : '#000'
                    }
                }
            }
        },
        legend : {
            show : true
        }
    });

    // Creates APDEX table
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.30833333333333335, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.0, 500, 1500, "06 POST /ventas"], "isController": false}, {"data": [0.25, 500, 1500, "02 POST /login-0"], "isController": false}, {"data": [0.05, 500, 1500, "06 POST /ventas-0"], "isController": false}, {"data": [0.5, 500, 1500, "03 GET /login (2FA)"], "isController": false}, {"data": [0.35, 500, 1500, "06 POST /ventas-1"], "isController": false}, {"data": [0.45, 500, 1500, "05 GET /ventas/nueva"], "isController": false}, {"data": [0.0, 500, 1500, "02 POST /login"], "isController": false}, {"data": [0.0, 500, 1500, "04 POST /login/verificar"], "isController": false}, {"data": [0.5, 500, 1500, "02 POST /login-1"], "isController": false}, {"data": [0.5, 500, 1500, "04 POST /login/verificar-0"], "isController": false}, {"data": [0.5, 500, 1500, "04 POST /login/verificar-1"], "isController": false}, {"data": [0.6, 500, 1500, "01 GET /login"], "isController": false}]}, function(index, item){
        switch(index){
            case 0:
                item = item.toFixed(3);
                break;
            case 1:
            case 2:
                item = formatDuration(item);
                break;
        }
        return item;
    }, [[0, 0]], 3);

    // Create statistics table
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 120, 0, 0.0, 1571.8916666666664, 251, 3489, 1333.5, 2961.5000000000005, 3185.5999999999995, 3475.5599999999995, 5.355469272995046, 99.74931975777659, 5.7934776241799435], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["06 POST /ventas", 10, 0, 0.0, 3006.5, 2729, 3253, 3025.0, 3246.4, 3253.0, 3253.0, 0.7110352673492605, 17.340511456555745, 1.3949900899459613], "isController": false}, {"data": ["02 POST /login-0", 10, 0, 0.0, 1489.6, 725, 2270, 1460.0, 2263.2, 2270.0, 2270.0, 0.7014098337658694, 1.024030958476538, 0.7014098337658694], "isController": false}, {"data": ["06 POST /ventas-0", 10, 0, 0.0, 1639.1999999999998, 1377, 1765, 1647.0, 1764.8, 1765.0, 1765.0, 0.7692307692307693, 1.1268028846153846, 0.8713942307692307], "isController": false}, {"data": ["03 GET /login (2FA)", 10, 0, 0.0, 966.3, 730, 1271, 929.5, 1266.8, 1271.0, 1271.0, 0.7983394539358135, 26.49878876935973, 0.6611248602905956], "isController": false}, {"data": ["06 POST /ventas-1", 10, 0, 0.0, 1366.6999999999998, 1063, 1639, 1348.5, 1633.0, 1639.0, 1639.0, 0.8028259473346179, 18.40306002127489, 0.6656242473506744], "isController": false}, {"data": ["05 GET /ventas/nueva", 10, 0, 0.0, 1317.1000000000001, 1196, 1527, 1327.0, 1515.8, 1527.0, 1527.0, 0.790076637433831, 7.039320509401912, 0.6596831298885992], "isController": false}, {"data": ["02 POST /login", 10, 0, 0.0, 2599.5, 1809, 3489, 2593.0, 3482.6, 3489.0, 3489.0, 0.6681812107443539, 23.154045002004544, 1.221518775892022], "isController": false}, {"data": ["04 POST /login/verificar", 10, 0, 0.0, 2276.5, 1915, 2510, 2349.0, 2506.1, 2510.0, 2510.0, 0.7283321194464676, 14.666219045884922, 1.3179681809905317], "isController": false}, {"data": ["02 POST /login-1", 10, 0, 0.0, 1109.4, 709, 1395, 1147.5, 1388.9, 1395.0, 1395.0, 0.7574609907589759, 25.141935170807454, 0.6272723829722769], "isController": false}, {"data": ["04 POST /login/verificar-0", 10, 0, 0.0, 999.6, 690, 1210, 1053.0, 1203.1, 1210.0, 1210.0, 0.799744081893794, 1.1715001199616124, 0.7841240802943058], "isController": false}, {"data": ["04 POST /login/verificar-1", 10, 0, 0.0, 1276.6, 1088, 1463, 1263.0, 1458.3, 1463.0, 1463.0, 0.7897022822395957, 14.74522230119245, 0.6547433961146648], "isController": false}, {"data": ["01 GET /login", 10, 0, 0.0, 815.7, 251, 1159, 901.5, 1156.4, 1159.0, 1159.0, 0.7475517679599313, 17.23311233834193, 0.08906378485460117], "isController": false}]}, function(index, item){
        switch(index){
            // Errors pct
            case 3:
                item = item.toFixed(2) + '%';
                break;
            // Mean
            case 4:
            // Mean
            case 7:
            // Median
            case 8:
            // Percentile 1
            case 9:
            // Percentile 2
            case 10:
            // Percentile 3
            case 11:
            // Throughput
            case 12:
            // Kbytes/s
            case 13:
            // Sent Kbytes/s
                item = item.toFixed(2);
                break;
        }
        return item;
    }, [[0, 0]], 0, summaryTableHeader);

    // Create error table
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": []}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 120, 0, "", "", "", "", "", "", "", "", "", ""], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
