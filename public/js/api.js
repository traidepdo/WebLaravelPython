async function api(url, method = 'GET', bodyData = null) {
    const isForm = bodyData instanceof FormData;

    const headers = {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
    };

    // FormData: KHÔNG đặt Content-Type, trình duyệt tự thêm multipart + boundary
    if (!isForm) {
        headers['Content-Type'] = 'application/json';
    }

    const options = {
        method: method.toUpperCase(),
        headers
    };

    if (bodyData !== null && options.method !== 'GET' && options.method !== 'HEAD') {
        options.body = isForm ? bodyData : JSON.stringify(bodyData);
    }

    try {
        const response = await fetch(url, options);
        const result = await response.json();

        if (response.ok) {
            return {
                success: true,
                data: result,
                message: result.message || "Thành công"
            };
        }

        return {
            success: false,
            data: result.errors || [],
            status: response.status,
            message: result.message || "Lỗi dữ liệu không hợp lệ"
        };
    } catch (error) {
        return {
            success: false,
            data: [],
            message: "Lỗi kết nối mạng hoặc server"
        };
    }
}