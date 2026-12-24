<div class="table-responsive">
	<table class="table" id="licensedata">
		<thead class="text-center bg-dark">
			<tr>
				<th scope="col">ID</th>
				<th scope="col">{{$License::attributeLabel('lic_fullname')}}</th>
				<th scope="col">{{$License::attributeLabel('lic_refnumber')}}</th>
				<th scope="col">{{$License::attributeLabel('lic_reference')}}</th>
				<th scope="col">{{$License::attributeLabel('lic_vehicle')}}</th>
				<th scope="col">{{$License::attributeLabel('lic_from_date')}}</th>
				<th scope="col">{{$License::attributeLabel('lic_end_date')}}</th>
				<th scope="col">{{$License::attributeLabel('lic_payable_amount')}}</th>
				<th scope="col">{{$License::attributeLabel('lic_paid_amount')}}</th>
				<th scope="col">{{$License::attributeLabel('lic_remainder_flag')}}</th>
				<th scope="col" colspan="1">Actions</th>
			</tr>
		</thead>
		<tbody class="table-bordered">
			@php
			$Settings = new \App\Models\Settings;
			$data = $License->filterQuery();
			@endphp
			@foreach ($data as $row)
				<tr>
					<td>{{ $row->lic_id }}</td>
					<td>{{ $row->lic_fullname }}</td>
					<td>{{ $row->lic_refnumber }}</td>
					<td>{{ $row->lic_reference }}</td>
					<td>{{ $row->lic_vehicle }}</td>
					<td>{{ $Settings::dispalyDate($row->lic_from_date) }}</td>
					<td>{{ $Settings::dispalyDate($row->lic_end_date) }}</td>
					<td>{{ $row->lic_payable_amount }}</td>
					<td>{{ $row->lic_paid_amount }}</td>
					<td>{{ $Settings::remainderData($row->lic_remainder_flag) }}</td>
					<td class="bg" style="white-space:nowrap;">
						<a href="{{url('/edit-license/'.$row->lic_id)}}" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i> Edit</a>
						{{-- <a href="{{url('/delete-license/'.$row->lic_id)}}" class="btn btn-sm btn-danger2 ask-confirm" data-prompt="Are tou sure want to delete?"><i class="fas fa-trash"></i></a> --}}
					</td>
				</tr>
			@endforeach
		</tbody>
		<tfoot>

		</tfoot>
	</table>
	<div colspan="10">{{ $data->appends($_GET)->links()}}</div>
</div>

