<?xml version="1.0"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:html="http://www.w3.org/TR/REC-html40">
 <Worksheet ss:Name="Master Items">
  <Table>
   <Row>
    <Cell><Data ss:Type="String">No</Data></Cell>
    <Cell><Data ss:Type="String">Nama kategori</Data></Cell>
    <Cell><Data ss:Type="String">Nama items</Data></Cell>
    <Cell><Data ss:Type="String">Nama supplier</Data></Cell>
    <Cell><Data ss:Type="String">Harga</Data></Cell>
    <Cell><Data ss:Type="String">Laba</Data></Cell>
    <Cell><Data ss:Type="String">Harga jual</Data></Cell>
   </Row>
   @foreach($items as $index => $item)
   <Row>
    <Cell><Data ss:Type="Number">{{ $index + 1 }}</Data></Cell>
    <Cell><Data ss:Type="String">{{ $item->categories->count() > 0 ? $item->categories->pluck('nama')->implode(', ') : '-' }}</Data></Cell>
    <Cell><Data ss:Type="String">{{ $item->nama }}</Data></Cell>
    <Cell><Data ss:Type="String">{{ $item->supplier }}</Data></Cell>
    <Cell><Data ss:Type="Number">{{ $item->harga_beli }}</Data></Cell>
    <Cell><Data ss:Type="Number">{{ $item->laba }}</Data></Cell>
    <Cell><Data ss:Type="Number">{{ $item->harga_beli + ($item->harga_beli * $item->laba / 100) }}</Data></Cell>
   </Row>
   @endforeach
  </Table>
 </Worksheet>
</Workbook>
