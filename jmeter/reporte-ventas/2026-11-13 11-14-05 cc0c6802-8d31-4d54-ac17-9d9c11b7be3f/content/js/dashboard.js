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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.04583333333333333, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.0, 500, 1500, "06 POST /ventas"], "isController": false}, {"data": [0.0, 500, 1500, "02 POST /login-0"], "isController": false}, {"data": [0.0, 500, 1500, "06 POST /ventas-0"], "isController": false}, {"data": [0.1, 500, 1500, "03 GET /login (2FA)"], "isController": false}, {"data": [0.0, 500, 1500, "06 POST /ventas-1"], "isController": false}, {"data": [0.0, 500, 1500, "05 GET /ventas/nueva"], "isController": false}, {"data": [0.0, 500, 1500, "02 POST /login"], "isController": false}, {"data": [0.0, 500, 1500, "04 POST /login/verificar"], "isController": false}, {"data": [0.1, 500, 1500, "02 POST /login-1"], "isController": false}, {"data": [0.0, 500, 1500, "04 POST /login/verificar-0"], "isController": false}, {"data": [0.0, 500, 1500, "04 POST /login/verificar-1"], "isController": false}, {"data": [0.35, 500, 1500, "01 GET /login"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 120, 0, 0.0, 2269.9083333333338, 640, 4639, 1858.0, 3638.9, 3986.25, 4619.679999999999, 3.6550820870518717, 70.86421274862172, 3.9540206854801863], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["06 POST /ventas", 10, 0, 0.0, 3622.5, 3543, 3755, 3604.5, 3749.5, 3755.0, 3755.0, 0.46253469010175763, 11.48928943108233, 0.9074533129047178], "isController": false}, {"data": ["02 POST /login-0", 10, 0, 0.0, 2001.3000000000002, 1521, 2404, 1996.0, 2402.8, 2404.0, 2404.0, 0.5281225244256668, 0.7710382558753631, 0.5281225244256668], "isController": false}, {"data": ["06 POST /ventas-0", 10, 0, 0.0, 1852.9, 1606, 2081, 1824.0, 2078.3, 2081.0, 2081.0, 0.5060728744939271, 0.7413176872469635, 0.5732856781376517], "isController": false}, {"data": ["03 GET /login (2FA)", 10, 0, 0.0, 1567.3, 1150, 1873, 1640.5, 1855.5, 1873.0, 1873.0, 0.5425347222222222, 18.008020189073353, 0.4492865668402778], "isController": false}, {"data": ["06 POST /ventas-1", 10, 0, 0.0, 1769.3999999999999, 1645, 1974, 1756.5, 1962.5, 1974.0, 1974.0, 0.49965024482861997, 11.679324472868991, 0.41426079869091637], "isController": false}, {"data": ["05 GET /ventas/nueva", 10, 0, 0.0, 1936.3, 1667, 2260, 1853.5, 2253.7, 2260.0, 2260.0, 0.5044136191677175, 4.4939115699873895, 0.4211656683480454], "isController": false}, {"data": ["02 POST /login", 10, 0, 0.0, 3598.8, 3291, 3987, 3525.5, 3985.5, 3987.0, 3987.0, 0.49581040210223615, 17.18099248847241, 0.9064033913431504], "isController": false}, {"data": ["04 POST /login/verificar", 10, 0, 0.0, 4005.7999999999997, 3435, 4639, 3975.0, 4629.8, 4639.0, 4639.0, 0.4663309084126096, 11.312167739227757, 0.8438585676646149], "isController": false}, {"data": ["02 POST /login-1", 10, 0, 0.0, 1596.7, 1233, 1931, 1621.0, 1911.1000000000001, 1931.0, 1931.0, 0.5463585204611267, 18.134941164016826, 0.45245314975687045], "isController": false}, {"data": ["04 POST /login/verificar-0", 10, 0, 0.0, 1945.6, 1620, 2359, 1831.5, 2354.3, 2359.0, 2359.0, 0.5238893545683152, 0.7674160467309303, 0.5136571406119027], "isController": false}, {"data": ["04 POST /login/verificar-1", 10, 0, 0.0, 2059.5, 1805, 2546, 1976.0, 2526.9, 2546.0, 2546.0, 0.5044390637610976, 11.497663816585955, 0.41823121595036317], "isController": false}, {"data": ["01 GET /login", 10, 0, 0.0, 1282.8000000000002, 640, 1642, 1407.0, 1633.1000000000001, 1642.0, 1642.0, 0.5705808513066302, 13.153448804633117, 0.06797935923770398], "isController": false}]}, function(index, item){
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
