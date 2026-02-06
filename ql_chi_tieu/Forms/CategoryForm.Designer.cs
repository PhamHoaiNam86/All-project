namespace QLChiTieu.Forms
{
    partial class CategoryForm
    {
        private System.ComponentModel.IContainer components = null;
        private Label lblCategoryName;
        private Label lblType;
        private TextBox txtCategoryName;
        private ComboBox cmbType;
        private Button btnAdd;
        private Button btnUpdate;
        private Button btnDelete;
        private DataGridView dgvCategories;

        protected override void Dispose(bool disposing)
        {
            if (disposing && (components != null))
            {
                components.Dispose();
            }
            base.Dispose(disposing);
        }

        private void InitializeComponent()
        {
            this.lblCategoryName = new Label();
            this.lblType = new Label();
            this.txtCategoryName = new TextBox();
            this.cmbType = new ComboBox();
            this.btnAdd = new Button();
            this.btnUpdate = new Button();
            this.btnDelete = new Button();
            this.dgvCategories = new DataGridView();
            ((System.ComponentModel.ISupportInitialize)(this.dgvCategories)).BeginInit();
            this.SuspendLayout();
            
            // lblCategoryName
            this.lblCategoryName.AutoSize = true;
            this.lblCategoryName.Location = new Point(20, 20);
            this.lblCategoryName.Name = "lblCategoryName";
            this.lblCategoryName.Size = new Size(90, 15);
            this.lblCategoryName.Text = "Tên danh mục:";
            
            // lblType
            this.lblType.AutoSize = true;
            this.lblType.Location = new Point(20, 60);
            this.lblType.Name = "lblType";
            this.lblType.Size = new Size(35, 15);
            this.lblType.Text = "Loại:";
            
            // txtCategoryName
            this.txtCategoryName.Location = new Point(120, 17);
            this.txtCategoryName.Name = "txtCategoryName";
            this.txtCategoryName.Size = new Size(200, 23);
            this.txtCategoryName.TabIndex = 0;
            
            // cmbType
            this.cmbType.DropDownStyle = ComboBoxStyle.DropDownList;
            this.cmbType.FormattingEnabled = true;
            this.cmbType.Location = new Point(120, 57);
            this.cmbType.Name = "cmbType";
            this.cmbType.Size = new Size(200, 23);
            this.cmbType.TabIndex = 1;
            
            // btnAdd
            this.btnAdd.Location = new Point(340, 17);
            this.btnAdd.Name = "btnAdd";
            this.btnAdd.Size = new Size(80, 30);
            this.btnAdd.TabIndex = 2;
            this.btnAdd.Text = "Thêm";
            this.btnAdd.UseVisualStyleBackColor = true;
            this.btnAdd.Click += new EventHandler(this.btnAdd_Click);
            
            // btnUpdate
            this.btnUpdate.Location = new Point(340, 53);
            this.btnUpdate.Name = "btnUpdate";
            this.btnUpdate.Size = new Size(80, 30);
            this.btnUpdate.TabIndex = 3;
            this.btnUpdate.Text = "Sửa";
            this.btnUpdate.UseVisualStyleBackColor = true;
            this.btnUpdate.Click += new EventHandler(this.btnUpdate_Click);
            
            // btnDelete
            this.btnDelete.Location = new Point(430, 17);
            this.btnDelete.Name = "btnDelete";
            this.btnDelete.Size = new Size(80, 30);
            this.btnDelete.TabIndex = 4;
            this.btnDelete.Text = "Xóa";
            this.btnDelete.UseVisualStyleBackColor = true;
            this.btnDelete.Click += new EventHandler(this.btnDelete_Click);
            
            // dgvCategories
            this.dgvCategories.AllowUserToAddRows = false;
            this.dgvCategories.AutoSizeColumnsMode = DataGridViewAutoSizeColumnsMode.Fill;
            this.dgvCategories.ColumnHeadersHeightSizeMode = DataGridViewColumnHeadersHeightSizeMode.AutoSize;
            this.dgvCategories.Location = new Point(20, 100);
            this.dgvCategories.Name = "dgvCategories";
            this.dgvCategories.ReadOnly = true;
            this.dgvCategories.SelectionMode = DataGridViewSelectionMode.FullRowSelect;
            this.dgvCategories.Size = new Size(560, 300);
            this.dgvCategories.TabIndex = 5;
            this.dgvCategories.SelectionChanged += new EventHandler(this.dgvCategories_SelectionChanged);
            
            // CategoryForm
            this.AutoScaleDimensions = new SizeF(7F, 15F);
            this.AutoScaleMode = AutoScaleMode.Font;
            this.ClientSize = new Size(600, 420);
            this.Controls.Add(this.lblCategoryName);
            this.Controls.Add(this.lblType);
            this.Controls.Add(this.txtCategoryName);
            this.Controls.Add(this.cmbType);
            this.Controls.Add(this.btnAdd);
            this.Controls.Add(this.btnUpdate);
            this.Controls.Add(this.btnDelete);
            this.Controls.Add(this.dgvCategories);
            this.FormBorderStyle = FormBorderStyle.FixedDialog;
            this.MaximizeBox = false;
            this.Name = "CategoryForm";
            this.StartPosition = FormStartPosition.CenterScreen;
            this.Text = "Quản lý Danh mục";
            this.Load += new EventHandler(this.CategoryForm_Load);
            ((System.ComponentModel.ISupportInitialize)(this.dgvCategories)).EndInit();
            this.ResumeLayout(false);
            this.PerformLayout();
        }
    }
}




