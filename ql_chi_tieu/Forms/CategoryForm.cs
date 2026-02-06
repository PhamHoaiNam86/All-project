using QLChiTieu.Models;
using QLChiTieu.Helpers;

namespace QLChiTieu.Forms
{
    public partial class CategoryForm : Form
    {
        private User currentUser;
        private List<Category> categories;
        private Category? selectedCategory;

        public CategoryForm(User user)
        {
            InitializeComponent();
            currentUser = user;
            LoadCategories();
        }

        private void LoadCategories()
        {
            categories = DatabaseHelper.GetCategories(currentUser.UserId);
            dgvCategories.DataSource = categories;
            dgvCategories.Columns["CategoryId"].Visible = false;
            dgvCategories.Columns["UserId"].Visible = false;
            dgvCategories.Columns["CreatedDate"].Visible = false;
            dgvCategories.Columns["CategoryName"].HeaderText = "Tên danh mục";
            dgvCategories.Columns["CategoryType"].HeaderText = "Loại";
        }

        private void btnAdd_Click(object sender, EventArgs e)
        {
            string categoryName = txtCategoryName.Text.Trim();
            string categoryType = cmbType.SelectedItem?.ToString() ?? "";

            if (string.IsNullOrEmpty(categoryName) || string.IsNullOrEmpty(categoryType))
            {
                MessageBox.Show("Vui lòng nhập đầy đủ thông tin!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            if (DatabaseHelper.AddCategory(categoryName, categoryType, currentUser.UserId))
            {
                MessageBox.Show("Thêm danh mục thành công!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Information);
                txtCategoryName.Clear();
                LoadCategories();
            }
            else
            {
                MessageBox.Show("Thêm danh mục thất bại!", "Lỗi", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }

        private void btnUpdate_Click(object sender, EventArgs e)
        {
            if (selectedCategory == null)
            {
                MessageBox.Show("Vui lòng chọn danh mục cần sửa!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            string categoryName = txtCategoryName.Text.Trim();
            string categoryType = cmbType.SelectedItem?.ToString() ?? "";

            if (string.IsNullOrEmpty(categoryName) || string.IsNullOrEmpty(categoryType))
            {
                MessageBox.Show("Vui lòng nhập đầy đủ thông tin!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            if (DatabaseHelper.UpdateCategory(selectedCategory.CategoryId, categoryName, categoryType))
            {
                MessageBox.Show("Cập nhật danh mục thành công!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Information);
                txtCategoryName.Clear();
                selectedCategory = null;
                LoadCategories();
            }
            else
            {
                MessageBox.Show("Cập nhật danh mục thất bại!", "Lỗi", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
        }

        private void btnDelete_Click(object sender, EventArgs e)
        {
            if (selectedCategory == null)
            {
                MessageBox.Show("Vui lòng chọn danh mục cần xóa!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Warning);
                return;
            }

            if (MessageBox.Show($"Bạn có chắc chắn muốn xóa danh mục '{selectedCategory.CategoryName}'?", "Xác nhận", MessageBoxButtons.YesNo, MessageBoxIcon.Question) == DialogResult.Yes)
            {
                if (DatabaseHelper.DeleteCategory(selectedCategory.CategoryId))
                {
                    MessageBox.Show("Xóa danh mục thành công!", "Thông báo", MessageBoxButtons.OK, MessageBoxIcon.Information);
                    txtCategoryName.Clear();
                    selectedCategory = null;
                    LoadCategories();
                }
                else
                {
                    MessageBox.Show("Xóa danh mục thất bại! Có thể danh mục đang được sử dụng.", "Lỗi", MessageBoxButtons.OK, MessageBoxIcon.Error);
                }
            }
        }

        private void dgvCategories_SelectionChanged(object sender, EventArgs e)
        {
            if (dgvCategories.SelectedRows.Count > 0)
            {
                int categoryId = (int)dgvCategories.SelectedRows[0].Cells["CategoryId"].Value;
                selectedCategory = categories.FirstOrDefault(c => c.CategoryId == categoryId);
                
                if (selectedCategory != null)
                {
                    txtCategoryName.Text = selectedCategory.CategoryName;
                    cmbType.SelectedItem = selectedCategory.CategoryType;
                }
            }
        }

        private void CategoryForm_Load(object sender, EventArgs e)
        {
            cmbType.Items.Add("Thu");
            cmbType.Items.Add("Chi");
        }
    }
}




