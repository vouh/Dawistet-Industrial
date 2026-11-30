<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size:14px">
    @foreach ($rows as $label => $value)
        <tr>
            <td width="120" style="padding:6px 0;color:#5f5a55;vertical-align:top">{{ $label }}</td>
            <td style="padding:6px 0;font-weight:bold;word-break:break-word">{{ $value }}</td>
        </tr>
    @endforeach
</table>
