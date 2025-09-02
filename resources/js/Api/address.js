async function initializeAddressDropdowns() {
    const countrySelect = document.getElementById('country_id');
    const stateSelect = document.getElementById('state_id');
    const citySelect = document.getElementById('city_id');

    const savedCountry = countrySelect?.getAttribute("data-selected");
    const savedState = stateSelect?.getAttribute("data-selected");
    const savedCity = citySelect?.getAttribute("data-selected");

    // Load states if country is pre-selected
    if (savedCountry) {
        const res = await fetch(`/Api/states/${savedCountry}`);
        const states = await res.json();
        states.forEach(state => {
            let option = new Option(state.name, state.id, false, state.id == savedState);
            stateSelect.add(option);
        });

        // Load cities if state is pre-selected
        if (savedState) {
            const resCities = await fetch(`/Api/cities/${savedState}`);
            const cities = await resCities.json();
            cities.forEach(city => {
                let option = new Option(city.name, city.id, false, city.id == savedCity);
                citySelect.add(option);
            });
        }
    }

    countrySelect?.addEventListener('change', async () => {
        const countryId = countrySelect.value;
        const response = await fetch(`/Api/states/${countryId}`);
        const states = await response.json();

        stateSelect.innerHTML = '<option value="">Select State</option>';
        citySelect.innerHTML = '<option value="">Select City</option>';

        states.forEach(state => {
            stateSelect.add(new Option(state.name, state.id));
        });
    });

    stateSelect?.addEventListener('change', async () => {
        const stateId = stateSelect.value;
        const response = await fetch(`/Api/cities/${stateId}`);
        const cities = await response.json();

        citySelect.innerHTML = '<option value="">Select City</option>';

        cities.forEach(city => {
            citySelect.add(new Option(city.name, city.id));
        });
    });
}

document.addEventListener('DOMContentLoaded', initializeAddressDropdowns);
