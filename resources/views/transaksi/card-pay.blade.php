<hr>

<div class="row justify-content-end">
    <div class="col-md-5">

        <table class="table">
            <tr>
                <th>Total</th>
                <td class="text-right">Rp 0</td>
            </tr>
            <tr>
                <th>Pajak 10%</th>
                <td class="text-right">Rp 0</td>
            </tr>
            <tr>
                <th>Total Bayar</th>
                <td class="text-right"><strong>Rp 0</strong></td>
            </tr>
        </table>

        <div class="form-group">
            <label>Cash</label>
            <input type="number" class="form-control"
                   placeholder="Jumlah Cash">
        </div>

        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('transaksi.index') }}"
               class="btn btn-secondary">
                Ke Transaksi
            </a>

            <button class="btn btn-danger">
                Kosongkan
            </button>

            <button class="btn btn-success">
                Bayar Transaksi
            </button>
        </div>

    </div>
</div>
