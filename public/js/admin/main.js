// Không cần import api vì bên Blade đã nhúng api.js trước đó rồi
async function getCategories(url, method = 'GET') {
    const res = await api(url, method);
    if (res.success || res.ok) {
        return res;
    }
    console.log(res);
    return [];
}

function printParent(categories, parentOption, parentId = null, prefix = '') {
    categories.forEach(category => {
        if (category.parent_id == parentId) {
            const option = document.createElement('option');
            option.textContent = prefix + category.name;
            option.value = category.id;
            parentOption.appendChild(option);
            printParent(categories, parentOption, category.id, prefix + '\u00A0\u00A0\u00A0|-- ');
        }
    });
}

