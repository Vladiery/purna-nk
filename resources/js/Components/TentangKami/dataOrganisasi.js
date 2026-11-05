import { FileText, Star, Wallet } from "@lucide/vue";

export const chairman = {
    initials: "HK",
    role: "Ketua",
    name: "Haedar A. Karim",
    period: "2024 - 2027",
};

export const deputyChairman = {
    initials: "BS",
    role: "Wakil Ketua",
    name: "Bambang Sardjono",
    period: "2024 - 2027",
};

export const executiveTeams = [
    {
        title: "Sekretaris",
        icon: FileText,
        members: [
            { initials: "HH", name: "Harry Dwi Husodo" },
            { initials: "HC", name: "Hernawan Chandra" },
        ],
    },
    {
        title: "Bendahara",
        icon: Wallet,
        members: [
            { initials: "MW", name: "Maimunah Wahab" },
            { initials: "PS", name: "Puji Setyastuti" },
        ],
    },
    {
        title: "Staf khusus",
        icon: Star,
        members: [
            { initials: "HN", name: "Hari Nuredhi" },
            { initials: "DH", name: "Didik Herdianto" },
            { initials: "IS", name: "Imam Sugianto" },
        ],
    },
];

export const regionCoordinators = [
    { region: "Sumatera Bag. Utara", name: "Alex Hendra" },
    { region: "Sumatera Bag. Selatan", name: "Fatoni Heri" },
    { region: "DKI - Banten - Jabar", name: "Putu Prapanca Widiasa" },
    { region: "Jateng - DIY - Kalimantan", name: "Iwan Sudrajad" },
    { region: "Jawa Timur", name: "Moh. Maksum" },
    { region: "Bali - Nusra", name: "Abdurahman" },
    { region: "Sulawesi - Maluku - Papua", name: "Mustafa Kamal" },
];

export const departments = [
    {
        title: "Bidang keanggotaan",
        count: 3,
        coordinator: "Titot Hendrito Hendro",
        members: ["M. Kamil Bambang Sutrisno", "M. Sopan"],
    },
    {
        title: "VIII. Bidang Kesejahteraan & Sosial",
        count: 4,
        coordinator: "Firdaus",
        members: ["Tati Supriati", "Iqn Surjandono", "Agus Ontowiryo"],
    },
    {
        title: "IX. General Affair",
        count: 1,
        coordinator: "Nuri Damayanti",
        members: [],
    },
];

export const advisoryBoards = [
    {
        title: "Dewan penasihat",
        count: 14,
        members: [
            "Moch. Soejoethi",
            "Robert Mulyono",
            "Kiming Marsono",
            "I Gusti Ngurah Putra",
            "Indradjaja Manopol",
            "Didiek Subandono",
            "Santoso Hardjendro",
            "Bambang Setyo Utomo",
            "Moch. Subagyo IN",
            "Sugeng Santoso",
            "Erijanto",
            "Edy Sularso",
            "Danny Koestanto",
            "T. Muhyil Rgina",
        ],
    },
    {
        title: "Dewan pembina",
        count: 10,
        members: [
            "Moegiarso",
            "Purwaningsih Nugroho",
            "Mulyo Suwiryo",
            "Herlan Sutrisno",
            "Sri Haryanto",
            "Firmansyah",
            "Arif Putranto",
            "Eduard Rixson Batubara",
            "Yusarwanto",
            "Hidayat Wahyudi",
        ],
    },
];
