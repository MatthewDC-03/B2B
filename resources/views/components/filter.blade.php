<section class="flex flex-col w-full h-fit p-1 md:p-5" >
    <h2 class="text-[#1E1E1E] font-semibold text-xl mb-5" >Products</h2>
<form action="#" class="rounded-lg shadow-md bg-white p-3 px-2 lg:px-6 flex flex-row items-center gap-1 lg:gap-10 justify-start" >
    <h2 class="text-[#1E1E1E] font-semibold text-sm md:text-lg whitespace-nowrap " >Sort by</h2>
    <div class="w-fit" >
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
    <div class=" w-22" >
        <x-dropdown
        name="sort"
        placeholder="Price"
        :options="[
            'low' => 'Low -> High',
            'high' => 'High -> Low'
        ]"
        wrongName="sortWrong"
        correctName="sortCorrect"
        />
        </div>


</form>
</section>