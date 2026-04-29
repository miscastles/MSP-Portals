// =============================
// VIEW ADVANCE DETAIL
// =============================
async function handleViewAdvanceDetail(
  statementtype = "View",
  searchby = "",
  searchvalue = ""
) {
  console.log("--handleViewAdvanceDetail--");
  console.log("statementtype:", statementtype);
  console.log("searchby:", searchby);
  console.log("searchvalue:", searchvalue);

  try {
    const payload = { statementtype, searchby, searchvalue };
    console.log(
      "📤 Sending request to fetch_view_advance_detail.php:",
      payload
    );

    const response = await fetch("/msp/includes/fetch_view_advance_detail.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload)
    });

    console.log("📥 Response status:", response.status, response.statusText);

    if (!response.ok) {
      const errorText = await response.text();
      console.error("❌ Server returned error:", errorText);
      throw new Error(`HTTP ${response.status} - ${errorText}`);
    }

    const result = await response.json();
    console.log("✅ Parsed response JSON:", result);

    return result.data || [];
  } catch (err) {
    console.error("⚠️ Error fetching advance detail:", err);
    return [];
  }
}

// =============================
// INSERT MAINTENANCE MASTER
// =============================
async function handleInsertMaintenanceMaster(
  statementType = "Insert",
  maintenanceType = "",
  sqlScript = ""
) {
  console.log("--handleInsertMaintenanceMaster--");
  console.log("statementType:", statementType);
  console.log("maintenanceType:", maintenanceType);
  console.log("sqlScript:", sqlScript);

  try {
    const payload = {
      statementType,
      maintenanceType,
      sqlScript
    };

    console.log(
      "📤 Sending request to insert_maintenance_master.php:",
      payload
    );

    const response = await fetch("../includes/insert_maintenance_master.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload)
    });

    console.log("📥 Response status:", response.status, response.statusText);

    if (!response.ok) {
      const errorText = await response.text();
      console.error("❌ Server returned error:", errorText);
      throw new Error(`HTTP ${response.status} - ${errorText}`);
    }

    const result = await response.json();
    console.log("✅ Parsed response JSON:", result);

    return result; // { success, errorMessage, lastInsertID }
  } catch (err) {
    console.error("⚠️ Error calling insertMaintenanceMaster:", err);
    return { success: false, errorMessage: err.message, lastInsertID: null };
  }
}

// =============================
// UPDATE COLLECTION DETAIL
// =============================
async function handleUpdateCollectionDetail(
  statementtype = "Update",
  searchby = "",
  searchvalue = ""
) {
  console.log("--handleUpdateCollectionDetail--");
  console.log("statementtype:", statementtype);
  console.log("searchby:", searchby);
  console.log("searchvalue:", searchvalue);

  try {
    const payload = { statementtype, searchby, searchvalue };
    console.log("📤 Sending request to update_collection_detail.php:", payload);

    const response = await fetch("../includes/update_collection_detail.php", {
      method: "PUT",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload)
    });

    console.log("📥 Response status:", response.status, response.statusText);

    if (!response.ok) {
      const errorText = await response.text();
      console.error("❌ Server returned error:", errorText);
      throw new Error(`HTTP ${response.status} - ${errorText}`);
    }

    const result = await response.json();
    console.log("✅ Parsed response JSON:", result);

    return result.data || [];
  } catch (err) {
    console.error("⚠️ Error update collection detail:", err);
    return [];
  }
}

// =============================
// DELETE COLLECTION DETAIL
// =============================
async function handleDeleteCollectionDetail(
  statementtype = "Delete",
  searchby = "",
  searchvalue = ""
) {
  console.log("--handleDeleteCollectionDetail--");
  console.log("statementtype:", statementtype);
  console.log("searchby:", searchby);
  console.log("searchvalue:", searchvalue);

  try {
    const payload = { statementtype, searchby, searchvalue };
    console.log("📤 Sending request to delete_collection_detail.php:", payload);

    const response = await fetch("../includes/delete_collection_detail.php", {
      method: "DEL",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload)
    });

    console.log("📥 Response status:", response.status, response.statusText);

    if (!response.ok) {
      const errorText = await response.text();
      console.error("❌ Server returned error:", errorText);
      throw new Error(`HTTP ${response.status} - ${errorText}`);
    }

    const result = await response.json();
    console.log("✅ Parsed response JSON:", result);

    return result.data || [];
  } catch (err) {
    console.error("⚠️ Error delete collection detail:", err);
    return [];
  }
}

// =============================
// GET INFO DETAIL
// =============================
async function handleGetInfoDetail(
  statementtype = "Search",
  searchby = "",
  searchvalue = ""
) {
  console.log("--handleGetInfoDetail--");
  console.log("statementtype:", statementtype);
  console.log("searchby:", searchby);
  console.log("searchvalue:", searchvalue);

  try {
    const payload = { statementtype, searchby, searchvalue };
    console.log("📤 Sending request to fetch_get_info_detail.php:", payload);

    const response = await fetch("../includes/fetch_get_info_detail.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload)
    });

    console.log("📥 Response status:", response.status, response.statusText);

    if (!response.ok) {
      const errorText = await response.text();
      console.error("❌ Server returned error:", errorText);
      throw new Error(`HTTP ${response.status} - ${errorText}`);
    }

    const result = await response.json();
    console.log("✅ Parsed response JSON:", result);

    // result = { data: [...], outResult: value }
    return result;
  } catch (err) {
    console.error("⚠️ Error fetching info detail:", err);
    return { data: [], outResult: null };
  }
}
