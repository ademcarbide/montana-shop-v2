import { Link } from '@inertiajs/react'

const colorMap = {
    'Noir':   '#0d0d0d',
    'Blanc':  '#ffffff',
    'Rouge':  '#e53e3e',
    'Bleu':   '#3182ce',
    'Vert':   '#38a169',
    'Jaune':  '#d69e2e',
    'Gris':   '#718096',
    'Marron': '#7B3F00',
    'Rose':   '#ed64a6',
    'Beige':  '#d4b896',
}

function List(props) {
    const products = props.products
    const productsList = products.map(product => {
        const colors = product.colors ? product.colors.split(',') : []

        return (
            <Link key={product.id} href={`/form?product=${product.id}`} className="card">
                {product.image && (
                    <img src={`/storage/${product.image}`} alt={product.name} />
                )}
                <div className="card-info">
                    <p className="card-name">{product.name}</p>
                    <p className="card-price">{product.price}DA</p>

                    {product.rating && (
                        <div className="card-stars">
                          <span className={product.rating >= 1 ? 'star filled' : 'star'}>★</span>
                           <span className={product.rating >= 2 ? 'star filled' : 'star'}>★</span>
                          <span className={product.rating >= 3 ? 'star filled' : 'star'}>★</span>
                          <span className={product.rating >= 4 ? 'star filled' : 'star'}>★</span>
                        <span className={product.rating >= 5 ? 'star filled' : 'star'}>★</span>
                     </div>
                )}
                    

                    {colors.length > 0 && (
                        <div className="card-colors">
                            {colors.map(color => (
                                <span key={color} className="card-color-circle"
                                    style={{
                                        backgroundColor: colorMap[color],
                                        border: color === 'Blanc' ? '2px solid #e2e2de' : '2px solid transparent'
                                    }}
                                    title={color}
                                />
                            ))}
                        </div>
                    )}
                </div>
            </Link>
        )
    })
    return <div className="cards-container">{productsList}</div>
}

export default List