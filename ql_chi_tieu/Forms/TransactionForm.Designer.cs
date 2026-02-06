namespace QLChiTieu.Forms
{
    partial class TransactionForm
    {
        private System.ComponentModel.IContainer components = null;
        private Label lblType;
        private Label lblCategory;
        private Label lblAmount;
        private Label lblDescription;
        private Label lblDate;
        private RadioButton rdoChi;
        private RadioButton rdoThu;
        private ComboBox cmbCategory;
        private TextBox txtAmount;
        private TextBox txtDescription;
        private DateTimePicker dtpDate;
        private Button btnAdd;
        private Button btnUpdate;
        private Button btnDelete;
        private DataGridView dgvTransactions;
        private GroupBox groupBoxInput;
        private GroupBox groupBoxList;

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
            this.lblType = new Label();
            this.lblCategory = new Label();
            this.lblAmount = new Label();
            this.lblDescription = new Label();
            this.lblDate = new Label();
            this.rdoChi = new RadioButton();
            this.rdoThu = new RadioButton();
            this.cmbCategory = new ComboBox();
            this.txtAmount = new TextBox();
            this.txtDescription = new TextBox();
            this.dtpDate = new DateTimePicker();
            this.btnAdd = new Button();
            this.btnUpdate = new Button();
            this.btnDelete = new Button();
            this.dgvTransactions = new DataGridView();
            this.groupBoxInput = new GroupBox();
            this.groupBoxList = new GroupBox();
            ((System.ComponentModel.ISupportInitialize)(this.dgvTransactions)).BeginInit();
            this.groupBoxInput.SuspendLayout();
            this.groupBoxList.SuspendLayout();
            this.SuspendLayout();
            
            // groupBoxInput
            this.groupBoxInput.Controls.Add(this.lblType);
            this.groupBoxInput.Controls.Add(this.lblCategory);
            this.groupBoxInput.Controls.Add(this.lblAmount);
            this.groupBoxInput.Controls.Add(this.lblDescription);
            this.groupBoxInput.Controls.Add(this.lblDate);
            this.groupBoxInput.Controls.Add(this.rdoChi);
            this.groupBoxInput.Controls.Add(this.rdoThu);
            this.groupBoxInput.Controls.Add(this.cmbCategory);
            this.groupBoxInput.Controls.Add(this.txtAmount);
            this.groupBoxInput.Controls.Add(this.txtDescription);
            this.groupBoxInput.Controls.Add(this.dtpDate);
            this.groupBoxInput.Controls.Add(this.btnAdd);
            this.groupBoxInput.Controls.Add(this.btnUpdate);
            this.groupBoxInput.Controls.Add(this.btnDelete);
            this.groupBoxInput.Location = new Point(20, 20);
            this.groupBoxInput.Name = "groupBoxInput";
            this.groupBoxInput.Size = new Size(500, 200);
            this.groupBoxInput.TabIndex = 0;
            this.groupBoxInput.TabStop = false;
            this.groupBoxInput.Text = "Thông tin giao dịch";
            
            // lblType
            this.lblType.AutoSize = true;
            this.lblType.Location = new Point(20, 30);
            this.lblType.Name = "lblType";
            this.lblType.Size = new Size(35, 15);
            this.lblType.Text = "Loại:";
            
            // rdoChi
            this.rdoChi.AutoSize = true;
            this.rdoChi.Checked = true;
            this.rdoChi.Location = new Point(70, 28);
            this.rdoChi.Name = "rdoChi";
            this.rdoChi.Size = new Size(45, 19);
            this.rdoChi.TabIndex = 0;
            this.rdoChi.TabStop = true;
            this.rdoChi.Text = "Chi";
            this.rdoChi.UseVisualStyleBackColor = true;
            this.rdoChi.CheckedChanged += new EventHandler(this.rdoChi_CheckedChanged);
            
            // rdoThu
            this.rdoThu.AutoSize = true;
            this.rdoThu.Location = new Point(130, 28);
            this.rdoThu.Name = "rdoThu";
            this.rdoThu.Size = new Size(45, 19);
            this.rdoThu.TabIndex = 1;
            this.rdoThu.Text = "Thu";
            this.rdoThu.UseVisualStyleBackColor = true;
            this.rdoThu.CheckedChanged += new EventHandler(this.rdoThu_CheckedChanged);
            
            // lblCategory
            this.lblCategory.AutoSize = true;
            this.lblCategory.Location = new Point(20, 60);
            this.lblCategory.Name = "lblCategory";
            this.lblCategory.Size = new Size(70, 15);
            this.lblCategory.Text = "Danh mục:";
            
            // cmbCategory
            this.cmbCategory.DropDownStyle = ComboBoxStyle.DropDownList;
            this.cmbCategory.FormattingEnabled = true;
            this.cmbCategory.Location = new Point(100, 57);
            this.cmbCategory.Name = "cmbCategory";
            this.cmbCategory.Size = new Size(200, 23);
            this.cmbCategory.TabIndex = 2;
            
            // lblAmount
            this.lblAmount.AutoSize = true;
            this.lblAmount.Location = new Point(20, 90);
            this.lblAmount.Name = "lblAmount";
            this.lblAmount.Size = new Size(55, 15);
            this.lblAmount.Text = "Số tiền:";
            
            // txtAmount
            this.txtAmount.Location = new Point(100, 87);
            this.txtAmount.Name = "txtAmount";
            this.txtAmount.Size = new Size(200, 23);
            this.txtAmount.TabIndex = 3;
            
            // lblDescription
            this.lblDescription.AutoSize = true;
            this.lblDescription.Location = new Point(20, 120);
            this.lblDescription.Name = "lblDescription";
            this.lblDescription.Size = new Size(55, 15);
            this.lblDescription.Text = "Ghi chú:";
            
            // txtDescription
            this.txtDescription.Location = new Point(100, 117);
            this.txtDescription.Name = "txtDescription";
            this.txtDescription.Size = new Size(200, 23);
            this.txtDescription.TabIndex = 4;
            
            // lblDate
            this.lblDate.AutoSize = true;
            this.lblDate.Location = new Point(20, 150);
            this.lblDate.Name = "lblDate";
            this.lblDate.Size = new Size(60, 15);
            this.lblDate.Text = "Ngày:";
            
            // dtpDate
            this.dtpDate.Format = DateTimePickerFormat.Short;
            this.dtpDate.Location = new Point(100, 147);
            this.dtpDate.Name = "dtpDate";
            this.dtpDate.Size = new Size(200, 23);
            this.dtpDate.TabIndex = 5;
            
            // btnAdd
            this.btnAdd.Location = new Point(320, 57);
            this.btnAdd.Name = "btnAdd";
            this.btnAdd.Size = new Size(80, 30);
            this.btnAdd.TabIndex = 6;
            this.btnAdd.Text = "Thêm";
            this.btnAdd.UseVisualStyleBackColor = true;
            this.btnAdd.Click += new EventHandler(this.btnAdd_Click);
            
            // btnUpdate
            this.btnUpdate.Location = new Point(320, 97);
            this.btnUpdate.Name = "btnUpdate";
            this.btnUpdate.Size = new Size(80, 30);
            this.btnUpdate.TabIndex = 7;
            this.btnUpdate.Text = "Sửa";
            this.btnUpdate.UseVisualStyleBackColor = true;
            this.btnUpdate.Click += new EventHandler(this.btnUpdate_Click);
            
            // btnDelete
            this.btnDelete.Location = new Point(320, 137);
            this.btnDelete.Name = "btnDelete";
            this.btnDelete.Size = new Size(80, 30);
            this.btnDelete.TabIndex = 8;
            this.btnDelete.Text = "Xóa";
            this.btnDelete.UseVisualStyleBackColor = true;
            this.btnDelete.Click += new EventHandler(this.btnDelete_Click);
            
            // groupBoxList
            this.groupBoxList.Controls.Add(this.dgvTransactions);
            this.groupBoxList.Location = new Point(20, 230);
            this.groupBoxList.Name = "groupBoxList";
            this.groupBoxList.Size = new Size(500, 300);
            this.groupBoxList.TabIndex = 1;
            this.groupBoxList.TabStop = false;
            this.groupBoxList.Text = "Danh sách giao dịch";
            
            // dgvTransactions
            this.dgvTransactions.AllowUserToAddRows = false;
            this.dgvTransactions.AutoSizeColumnsMode = DataGridViewAutoSizeColumnsMode.Fill;
            this.dgvTransactions.ColumnHeadersHeightSizeMode = DataGridViewColumnHeadersHeightSizeMode.AutoSize;
            this.dgvTransactions.Dock = DockStyle.Fill;
            this.dgvTransactions.Location = new Point(3, 19);
            this.dgvTransactions.Name = "dgvTransactions";
            this.dgvTransactions.ReadOnly = true;
            this.dgvTransactions.SelectionMode = DataGridViewSelectionMode.FullRowSelect;
            this.dgvTransactions.Size = new Size(494, 278);
            this.dgvTransactions.TabIndex = 0;
            this.dgvTransactions.SelectionChanged += new EventHandler(this.dgvTransactions_SelectionChanged);
            
            // TransactionForm
            this.AutoScaleDimensions = new SizeF(7F, 15F);
            this.AutoScaleMode = AutoScaleMode.Font;
            this.ClientSize = new Size(540, 550);
            this.Controls.Add(this.groupBoxInput);
            this.Controls.Add(this.groupBoxList);
            this.FormBorderStyle = FormBorderStyle.FixedDialog;
            this.MaximizeBox = false;
            this.Name = "TransactionForm";
            this.StartPosition = FormStartPosition.CenterScreen;
            this.Text = "Nhập Thu/Chi";
            this.Load += new EventHandler(this.TransactionForm_Load);
            ((System.ComponentModel.ISupportInitialize)(this.dgvTransactions)).EndInit();
            this.groupBoxInput.ResumeLayout(false);
            this.groupBoxInput.PerformLayout();
            this.groupBoxList.ResumeLayout(false);
            this.ResumeLayout(false);
        }
    }
}




