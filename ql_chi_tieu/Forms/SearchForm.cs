using QLChiTieu.Models;
using QLChiTieu.Helpers;

namespace QLChiTieu.Forms
{
    public partial class SearchForm : Form
    {
        private User currentUser;
        private List<Category> categories;

        public SearchForm(User user)
        {
            InitializeComponent();
            currentUser = user;
            LoadCategories();
            LoadTransactions();
        }

        private void LoadCategories()
        {
            categories = DatabaseHelper.GetCategories(currentUser.UserId);
            cmbCategory.Items.Add("Tất cả");
            foreach (var category in categories)
            {
                cmbCategory.Items.Add(category.CategoryName);
            }
            cmbCategory.SelectedIndex = 0;
        }

        private void LoadTransactions()
        {
            DateTime? startDate = chkDateRange.Checked ? dtpStartDate.Value : null;
            DateTime? endDate = chkDateRange.Checked ? dtpEndDate.Value.AddDays(1).AddSeconds(-1) : null;
            
            string? transactionType = null;
            if (cmbType.SelectedIndex > 0)
            {
                transactionType = cmbType.SelectedItem?.ToString();
            }

            int? categoryId = null;
            if (cmbCategory.SelectedIndex > 0)
            {
                string selectedCategoryName = cmbCategory.SelectedItem?.ToString() ?? "";
                var category = categories.FirstOrDefault(c => c.CategoryName == selectedCategoryName);
                if (category != null)
                    categoryId = category.CategoryId;
            }

            var transactions = DatabaseHelper.GetTransactions(currentUser.UserId, startDate, endDate, transactionType, categoryId);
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

        private void btnSearch_Click(object sender, EventArgs e)
        {
            LoadTransactions();
        }

        private void chkDateRange_CheckedChanged(object sender, EventArgs e)
        {
            dtpStartDate.Enabled = chkDateRange.Checked;
            dtpEndDate.Enabled = chkDateRange.Checked;
        }

        private void SearchForm_Load(object sender, EventArgs e)
        {
            cmbType.Items.Add("Tất cả");
            cmbType.Items.Add("Thu");
            cmbType.Items.Add("Chi");
            cmbType.SelectedIndex = 0;
            
            dtpStartDate.Value = new DateTime(DateTime.Now.Year, DateTime.Now.Month, 1);
            dtpEndDate.Value = DateTime.Now;
            dtpStartDate.Enabled = false;
            dtpEndDate.Enabled = false;
        }
    }
}




