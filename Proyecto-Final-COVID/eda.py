import pandas as pd

df_tests_vaccines = pd.read_csv("data/CovidVaccinations.csv")
df_cases = pd.read_csv("data/CovidDeaths.csv")

df_tests_vaccines["date"] = pd.to_datetime(df_tests_vaccines["date"])
df_cases["date"] = pd.to_datetime(df_cases["date"])

df = df_cases.merge(
    df_tests_vaccines,
    on=["iso_code", "date"],
    how="outer"
)

df = df[df["iso_code"].str.len() == 3]

df = df.dropna(subset=[
    "total_cases",
    "total_tests",
    "people_vaccinated"
], how="all")

cols_keep = [
    "iso_code",
    "date",

    # casos
    "total_cases",
    "new_cases",
    "total_deaths",
    "new_deaths",

    # tests
    "total_tests",
    "positive_rate",

    # vacunas
    "people_vaccinated",
    "people_fully_vaccinated",
    "total_boosters",

    # contexto mínimo
    "population",
    "median_age",
    "gdp_per_capita"
]

df = df[[c for c in cols_keep if c in df.columns]]

df = df.round(1)

df["iso_code"] = df["iso_code"].astype("category")

for col in df.select_dtypes(include="float"):
    df[col] = df[col].astype("float32")

for col in df.select_dtypes(include="int"):
    df[col] = df[col].astype("int32")

df = df.sort_values("date")

df = df.groupby([
    "iso_code",
    pd.Grouper(key="date", freq="W")
]).mean().reset_index()

df = df.sort_values(["iso_code", "date"])

df['year'] = df['date'].dt.year

# Load additional datasets
df_fertility = pd.read_csv("data/children-born-per-woman.csv")[['Code', 'Year', 'Total fertility rate']].rename(columns={'Code': 'iso_code', 'Year': 'year', 'Total fertility rate': 'fertility_rate'})
df_density = pd.read_csv("data/population-density.csv")[['Code', 'Year', 'Population density']].rename(columns={'Code': 'iso_code', 'Year': 'year', 'Population density': 'population_density'})
df_growth = pd.read_csv("data/population-growth-rates.csv")[['Code', 'Year', 'Population growth rate']].rename(columns={'Code': 'iso_code', 'Year': 'year', 'Population growth rate': 'population_growth_rate'})
df_sanitation = pd.read_csv("data/access-to-sanitation-facilities.csv", sep=';')[['Code', 'Year', 'Safely managed', 'Limited', 'No access (open defecation)']].rename(columns={'Code': 'iso_code', 'Year': 'year', 'Safely managed': 'sanitation_access', 'Limited': 'sanitation_limited', 'No access (open defecation)': 'no_sanitation'})

# Merge data
df = df.merge(df_fertility, on=['iso_code', 'year'], how='left')
df = df.merge(df_density, on=['iso_code', 'year'], how='left')
df = df.merge(df_growth, on=['iso_code', 'year'], how='left')
df = df.merge(df_sanitation, on=['iso_code', 'year'], how='left')

df['sanitation_access'] = df['sanitation_access'].str.replace('.', '', regex=False)
df['sanitation_limited'] = df['sanitation_limited'].str.replace('.', '', regex=False)
df['no_sanitation'] = df['no_sanitation'].str.replace('.', '', regex=False)

df[['sanitation_access', 'sanitation_limited', 'no_sanitation']] = df[['sanitation_access', 'sanitation_limited', 'no_sanitation']].astype(float)

print(df.info())

for col in ['sanitation_access', 'sanitation_limited', 'no_sanitation']:
    df[col] = df[col].where(
        df[col] > 1, 
        df[col] * df['population'] 
    )

df.to_csv("clean/covid_dataset.csv", index=False)

print("Dataset final optimizado generado.")

len(df)