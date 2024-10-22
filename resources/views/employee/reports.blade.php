<x-employee-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reports') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">

            <div>
                <div class="columns-2" >
                    <div class="w-full" >
                        <x-label for="fromDate">{{ __('From') }}</x-label>
                        <x-input class="w-full" type="date" id="fromDate"> </x-input>
                    </div>
                    <div class="w-full">
                        <x-label for="toDate">{{ __('To') }}</x-label>
                        <x-input class="w-full" type="date" id="toDate"></x-input>
                    </div>

                </div>

                <x-button type="submit" class="mt-2" onclick="reloadCharts()" wire:loading.attr="disabled">
                    {{ __('Submit') }}
                </x-button>

                {{-- <div id="chart1" class="mt-5" style="height: 500px;"></div> --}}

            </div>

            <x-section-border></x-section-border>

            @livewire('employee.report.employee-product-orders')

        </div>
    </div>

    <!-- Charting library -->
    <script src="https://unpkg.com/chart.js@^2.9.3/dist/Chart.min.js"></script>
    <!-- Chartisan -->
    <script src="https://unpkg.com/@chartisan/chartjs@^2.1.0/dist/chartisan_chartjs.umd.js"></script>

    <script>

        // const colors = [
        //     'rgba(255, 99, 132, 0.7)',
        //     'rgba(54, 162, 235, 0.7)',
        //     'rgba(255, 206, 86, 0.7)',
        //     'rgba(75, 192, 192, 0.7)',
        //     'rgba(153, 102, 255, 0.7)',
        //     'rgba(255, 159, 64, 0.7)'
        // ];


        // const chart1 = new Chartisan({
        //     el: '#chart1',
        //     url: "@chart('employee_orders_per_day_chart')",
        //     hooks: new ChartisanHooks()
        //         .datasets([{type:'line', hidden:false}])
        //         .colors(colors)
        //         .title('Recargas por día')
        //     });

        function reloadCharts() {

            let date1 = $('#fromDate').val();
            var date2= $('#toDate').val();

            // let url1 = "@chart('employee_orders_per_day_chart')?from="+date1+'&to='+date2;

            // chart1.update({
            //     url: url1
            // });

            Livewire.dispatch('getData', {
                'from': date1,
                'to': date2,
            });
        }

    </script>

</x-employee-layout>
