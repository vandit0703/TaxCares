(function () {
  function toNumber(value) {
    if (typeof value === 'number') {
      return value;
    }

    var normalized = String(value || '').replace(/[^0-9.-]/g, '');
    var numeric = parseFloat(normalized);
    return Number.isNaN(numeric) ? 0 : numeric;
  }

  function compareValues(left, right, type) {
    if (type === 'money' || type === 'number') {
      return toNumber(left) - toNumber(right);
    }

    return String(left || '').localeCompare(String(right || ''), undefined, { sensitivity: 'base' });
  }

  function csvEscape(value) {
    var text = String(value == null ? '' : value);
    if (/[",\n]/.test(text)) {
      return '"' + text.replace(/"/g, '""') + '"';
    }
    return text;
  }

  function initGrid(container) {
    var table = container.querySelector('[data-gst-grid-table]');
    var body = container.querySelector('tbody');
    if (!table || !body) {
      return;
    }

    var rows = Array.prototype.slice.call(body.querySelectorAll('tr[data-grid-row]'));
    if (!rows.length) {
      return;
    }

    var pageSizeSelect = container.querySelector('[data-gst-grid-page-size]');
    var searchInput = container.querySelector('[data-gst-grid-search]');
    var filterInputs = Array.prototype.slice.call(container.querySelectorAll('[data-gst-grid-filter]'));
    var sortButtons = Array.prototype.slice.call(container.querySelectorAll('[data-gst-sort-key]'));
    var paginationMeta = container.querySelector('[data-gst-grid-meta]');
    var pageButtons = container.querySelector('[data-gst-grid-pages]');
    var exportButton = container.querySelector('[data-gst-grid-export]');
    var emptyRow = container.querySelector('[data-gst-grid-empty-row]');

    var state = {
      search: '',
      filters: {},
      sortKey: '',
      sortType: 'text',
      sortDirection: 'asc',
      page: 1,
      pageSize: pageSizeSelect ? parseInt(pageSizeSelect.value, 10) || 10 : 10
    };

    function getCellValue(row, key) {
      var cell = row.querySelector('[data-grid-key="' + key + '"]');
      return cell ? cell.getAttribute('data-grid-value') || cell.textContent || '' : '';
    }

    function applyState() {
      var filtered = rows.filter(function (row) {
        var query = state.search.trim().toLowerCase();
        if (query) {
          var text = (row.getAttribute('data-grid-search') || row.textContent || '').toLowerCase();
          if (text.indexOf(query) === -1) {
            return false;
          }
        }

        return filterInputs.every(function (input) {
          var key = input.getAttribute('data-gst-grid-filter');
          var value = (state.filters[key] || '').trim().toLowerCase();
          if (!value) {
            return true;
          }
          return String(getCellValue(row, key)).trim().toLowerCase() === value;
        });
      });

      if (state.sortKey) {
        filtered.sort(function (left, right) {
          var result = compareValues(getCellValue(left, state.sortKey), getCellValue(right, state.sortKey), state.sortType);
          return state.sortDirection === 'asc' ? result : -result;
        });
      }

      var total = filtered.length;
      var totalPages = Math.max(1, Math.ceil(total / state.pageSize));
      if (state.page > totalPages) {
        state.page = totalPages;
      }

      var start = (state.page - 1) * state.pageSize;
      var pageRows = filtered.slice(start, start + state.pageSize);

      rows.forEach(function (row) {
        row.hidden = pageRows.indexOf(row) === -1;
      });

      if (emptyRow) {
        emptyRow.hidden = total !== 0;
      }

      if (paginationMeta) {
        if (total === 0) {
          paginationMeta.textContent = 'No matching records';
        } else {
          paginationMeta.textContent = 'Showing ' + (start + 1) + '-' + Math.min(start + state.pageSize, total) + ' of ' + total + ' records';
        }
      }

      if (pageButtons) {
        pageButtons.innerHTML = '';
        for (var page = 1; page <= totalPages; page++) {
          var button = document.createElement('button');
          button.type = 'button';
          button.className = 'gst-grid-page-button' + (page === state.page ? ' is-active' : '');
          button.textContent = String(page);
          button.addEventListener('click', function (event) {
            state.page = parseInt(event.currentTarget.textContent, 10) || 1;
            applyState();
          });
          pageButtons.appendChild(button);
        }
      }

      container.setAttribute('data-gst-grid-visible', String(total));
      container._gstVisibleRows = filtered;
    }

    if (searchInput) {
      var searchTimer = null;
      searchInput.addEventListener('input', function () {
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(function () {
          state.search = searchInput.value || '';
          state.page = 1;
          applyState();
        }, 160);
      });
    }

    filterInputs.forEach(function (input) {
      input.addEventListener('change', function () {
        state.filters[input.getAttribute('data-gst-grid-filter')] = input.value || '';
        state.page = 1;
        applyState();
      });
    });

    sortButtons.forEach(function (button) {
      button.addEventListener('click', function () {
        var key = button.getAttribute('data-gst-sort-key') || '';
        var type = button.getAttribute('data-gst-sort-type') || 'text';
        if (state.sortKey === key) {
          state.sortDirection = state.sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
          state.sortKey = key;
          state.sortType = type;
          state.sortDirection = 'asc';
        }

        sortButtons.forEach(function (candidate) {
          candidate.setAttribute('aria-sort', candidate === button ? state.sortDirection : 'none');
        });

        applyState();
      });
    });

    if (pageSizeSelect) {
      pageSizeSelect.addEventListener('change', function () {
        state.pageSize = parseInt(pageSizeSelect.value, 10) || 10;
        state.page = 1;
        applyState();
      });
    }

    if (exportButton) {
      exportButton.addEventListener('click', function () {
        var exportRows = container._gstVisibleRows || rows.filter(function (row) { return !row.hidden; });
        var headers = Array.prototype.slice.call(table.querySelectorAll('thead th[data-grid-label]')).map(function (header) {
          return header.getAttribute('data-grid-label') || header.textContent || '';
        });
        var keys = Array.prototype.slice.call(table.querySelectorAll('thead th[data-grid-key]')).map(function (header) {
          return header.getAttribute('data-grid-key') || '';
        });
        var csvLines = [headers.map(csvEscape).join(',')];

        exportRows.forEach(function (row) {
          var line = keys.map(function (key) {
            return csvEscape(getCellValue(row, key));
          }).join(',');
          csvLines.push(line);
        });

        var blob = new Blob([csvLines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        var url = URL.createObjectURL(blob);
        var link = document.createElement('a');
        link.href = url;
        link.download = (container.getAttribute('data-gst-export-name') || 'gst-export') + '.csv';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
      });
    }

    applyState();
  }

  document.addEventListener('DOMContentLoaded', function () {
    Array.prototype.slice.call(document.querySelectorAll('[data-gst-grid]')).forEach(initGrid);
    Array.prototype.slice.call(document.querySelectorAll('.gst-skeleton')).forEach(function (node) {
      node.classList.remove('gst-skeleton');
    });
  });
})();
