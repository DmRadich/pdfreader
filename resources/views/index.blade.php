<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PDF Generator</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white w-full max-w-lg p-8 rounded-xl shadow-lg">

    <h1 class="text-2xl font-bold mb-6 text-center">
        PDF Generator
    </h1>

    {{-- Template select --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">
            Select template
        </label>

        <select id="templateSelect"
                class="w-full border rounded-lg px-3 py-2">

            <option value="">-- choose --</option>

            @foreach($templates as $tpl)
                <option value="{{ $tpl }}">{{ $tpl }}</option>
            @endforeach
        </select>
    </div>

    <form id="dynamicForm"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        {{-- Dynamic fields --}}
        <div id="fields" class="space-y-3 mb-4"></div>

        {{-- CSV --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">
                CSV file
            </label>

            <input type="file"
                   name="csv"
                   required
                   class="w-full border rounded-lg px-3 py-2">
        </div>

        <button
            type="submit"
            class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
            Generate PDF
        </button>

    </form>
</div>

<script>
    const select = document.getElementById('templateSelect')
    const fieldsBox = document.getElementById('fields')
    const form = document.getElementById('dynamicForm')

    select.addEventListener('change', async function () {

        if (!this.value) return

        const response = await fetch('/template/' + this.value)
        const config = await response.json()

        fieldsBox.innerHTML = ''

        config.fields.forEach(field => {
            fieldsBox.innerHTML += `
            <div>
                <label class="block mb-1 font-medium">
                    ${field.label}
                </label>

                <input
                    type="${field.type}"
                    name="${field.name}"
                    required
                    class="w-full border rounded-lg px-3 py-2"
                >
            </div>
        `
        })
    })

    form.addEventListener('submit', function (e) {

        const template = select.value

        if (!template) {
            alert('Choose template first')
            e.preventDefault()
            return
        }

        form.action = '/generate/' + template
    })
</script>

</body>
</html>
