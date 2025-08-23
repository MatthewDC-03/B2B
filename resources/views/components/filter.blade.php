<section class="flex flex-col w-full h-fit p-5" >
    <h2 class="text-[#1E1E1E] font-semibold text-xl mb-5" >Products</h2>
<form action="#" class="rounded-lg shadow-md bg-white p-3 px-6 flex flex-row items-center gap-10 justify-start" >
    <h2 class="text-[#1E1E1E] font-semibold text-lg" >Sort by</h2>
    <div>
    <x-dropdown
    name="location"
    placeholder="Location"
    :options="[
        'buyer' => 'Buyer',
        'supplier' => 'Supplier',
        'both' => 'Both'
    ]"
    wrongName="locationWrong"
    correctName="locationCorrect"
    />
    </div>
    <div>
        <x-dropdown
        name="price"
        placeholder="Price"
        :options="[
            'buyer' => 'Buyer',
            'supplier' => 'Supplier',
            'both' => 'Both'
        ]"
        wrongName="locationWrong"
        correctName="locationCorrect"
        />
        </div>


</form>
</section>