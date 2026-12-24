<div class="table-responsive">
	<table class="table" id="attributedata">
		<thead class="text-center bg-dark">
			<tr>
				<th scope="col">{{$attribute::attributeLabel('attr_id')}}</th>
				<th scope="col">{{$attribute::attributeLabel('attr_type')}}</th>
				<th scope="col">{{$attribute::attributeLabel('attr_value')}}</th>
			</tr>
		</thead>
		<tbody class="table-bordered">
			@php
			$Settings = new \App\Models\Settings;
			$data = $attribute->filterQuery();
			@endphp
			@foreach ($data as $row)
				<tr>
					<td>{{ $row->attr_id }}</td>
					<td>{{ $row->attr_type }}</td>
					<td>{{ $row->attr_value }}</td>
				</tr>
			@endforeach
			@if (!count($data))
			<tr>
				<td colspan="3"> No records Found</td>
			</tr>
			@endif
		</tbody>
		<tfoot>

		</tfoot>
	</table>
	<div colspan="10">{{ $data->appends($_GET)->links()}}</div>
</div>

