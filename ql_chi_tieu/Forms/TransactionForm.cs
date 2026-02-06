using QLChiTieu.Models;
using QLChiTieu.Helpers;

namespace QLChiTieu.Forms
{
    public partial class TransactionForm : Form
    {
        private User currentUser;
        private List<Category> categories;
        private Transaction? selectedTransaction;
        private string currentType = "Chi";

        public TransactionForm(User user)
        {
            InitializeComponent();
            currentUser = user;
            LoadTransactions();
        }

        private void LoadCategories()
        {
            categories = DatabaseHelper.GetCategories(currentUser.UserId, currentType);
            cmbCategory.DataSource = categories;
            cmbCategory.DisplayMember = "CategoryName";
            cmbCategory.ValueMember = "CategoryId";
        }

        private void LoadTransactions()
        {
            var transactions = DatabaseHelper.GetTransactions(currentUser.UserId);
            dgvTransactions.DataSource = transactions;
            dgvTransactions.Columns["TransactionId"].Visible = false;
            dgvTransactions.Columns["UserId"].Visible = false;
            dgvTransactions.Columns["CategoryId"].Visible = false;
            dgvTransactions.Columns["CreatedDate"].Visible = false;
            dgvTransactions.Columns["CategoryName"].HeaderText = "Danh mục";
            dgvTransactions.Columns["TransactionType"].HeaderText = "Loại";
            dgvTransactions.Columns["Amount"].HeaderText = "Số tiền";
            dgvTransactions.Columns["Description"].HeaderText = "Ghi chú";
            dgvTransactions.Columns["TransactionDate"].HeaderText = "Ngày";
            dgvTransactions.Columns["Amount"].DefaultCellStyle.Format = "N0";
            dgvTransactions.Columns["TransactionDate"].DefaultCellStyle.Format = "dd/MM/yyyy";
        }

        private void rdoChi_CheckedChanged(object sender, EventArgs e)
        {
            if (rdoChi.Checked)
            {
                currentType = "Chi";
                LoadCategories();
            }
        }

        private void rdoThu_CheckedChanged(object sender, EventArgs e)
        {
            if (rdoThu.Checked)
            {
                currentType = "Thu";
                LoadCategories();
            }
        }

        private void btnAdd_Click(object sender, EventArgs e)
        {
            if (cmbCategory.SelectedValue == null)
            {
                MessageBox.Show("Vui lòng chọn danh mục!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            if (!decimal.TryParse(txtAmount.Text, out decimal amount) || amount <= 0)
            {
                MessageBox.Show("Vui lòng nhập số tiền hợp lệ!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            int categoryId = (int)cmbCategory.SelectedValue;
            string description = txtDescription.Text.Trim();
            DateTime transactionDate = dtpDate.Value;

            if (DatabaseHelper.AddTransaction(currentUser.UserId, categoryId, currentType, amount, description, transactionDate))
            {
                MessageBox.Show("Thêm giao dịch thành công!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Information);
                ClearForm();
                LoadTransactions();
            }
            else
            {
                MessageBox.Show("Thêm giao dịch thất bại!", "Lỗi", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }

        private void btnUpdate_Click(object sender, EventArgs e)
        {
            if (selectedTransaction == null)
            {
                MessageBox.Show("Vui lòng chọn giao dịch cần sửa!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            if (cmbCategory.SelectedValue == null)
            {
                MessageBox.Show("Vui lòng chọn danh mục!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            if (!decimal.TryParse(txtAmount.Text, out decimal amount) || amount <= 0)
            {
                MessageBox.Show("Vui lòng nhập số tiền hợp lệ!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            int categoryId = (int)cmbCategory.SelectedValue;
            string description = txtDescription.Text.Trim();
            DateTime transactionDate = dtpDate.Value;

            if (DatabaseHelper.UpdateTransaction(selectedTransaction.TransactionId, categoryId, amount, description, transactionDate))
            {
                MessageBox.Show("Cập nhật giao dịch thành công!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Information);
                ClearForm();
                selectedTransaction = null;
                LoadTransactions();
            }
            else
            {
                MessageBox.Show("Cập nhật giao dịch thất bại!", "Lỗi", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }

        private void btnDelete_Click(object sender, EventArgs e)
        {
            if (selectedTransaction == null)
            {
                MessageBox.Show("Vui lòng chọn giao dịch cần xóa!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            if (MessageBox.Show("Bạn có chắc chắn muốn xóa giao dịch này?", "Xác nhận", MessageBoxButtons.YesNo, MessageBoxIcon.Question) == DialogResult.Yes)
            {
                if (DatabaseHelper.DeleteTransaction(selectedTransaction.TransactionId))
                {
                    MessageBox.Show("Xóa giao dịch thành công!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Information);
                    ClearForm();
                    selectedTransaction = null;
                    LoadTransactions();
                }
                else
                {
                    MessageBox.Show("Xóa giao dịch thất bại!", "Lỗi", MessageBoxButtons.OK, MessageBoxIcon.Error);
                }
            }
        }

        private void dgvTransactions_SelectionChanged(object sender, EventArgs e)
        {
            if (dgvTransactions.SelectedRows.Count > 0)
            {
                int transactionId = (int)dgvTransactions.SelectedRows[0].Cells["TransactionId"].Value;
                var transactions = DatabaseHelper.GetTransactions(currentUser.UserId);
                selectedTransaction = transactions.FirstOrDefault(t => t.TransactionId == transactionId);
                
                if (selectedTransaction != null)
                {
                    currentType = selectedTransaction.TransactionType;
                    rdoChi.Checked = currentType == "Chi";
                    rdoThu.Checked = currentType == "Thu";
                    LoadCategories();
                    cmbCategory.SelectedValue = selectedTransaction.CategoryId;
                    txtAmount.Text = selectedTransaction.Amount.ToString();
                    txtDescription.Text = selectedTransaction.Description;
                    dtpDate.Value = selectedTransaction.TransactionDate;
                }
            }
        }

        private void ClearForm()
        {
            txtAmount.Clear();
            txtDescription.Clear();
            dtpDate.Value = DateTime.Now;
        }

        private void TransactionForm_Load(object sender, EventArgs e)
        {
            rdoChi.Checked = true;
            dtpDate.Value = DateTime.Now;
            LoadCategories();
        }
    }
}

