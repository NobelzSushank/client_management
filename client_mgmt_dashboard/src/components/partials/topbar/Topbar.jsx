import { Icon } from '@iconify/react'
import Link from 'next/link'
import React from 'react'

const Topbar = () => {
    return (
        <>
            <div className="py-3 px-4 bg-dark dark:bg-primary z-40 sticky top-0">
                <div className="flex itemx-center xl:justify-between lg:justify-center xl:gap-0 lg:gap-0 flex-wrap justify-center">
                    <div className="flex items-center gap-12">
                        <h1 className="uppercase text-white text-[19px]">{process.env.NEXT_PUBLIC_APP_NAME}</h1>

                        <div className="lg:flex items-center gap-3 hidden">
                            <Link
                                href=""
                                className="flex items-center gap-1 text-white bg-transparent hover:bg-primary py-2 px-3 rounded-full"
                            >
                                <Icon icon="tabler:lifebuoy" className='shrink-0 text-[19px]' />
                            </Link>


                        </div>
                    </div>
                </div>
            </div>
        </>        
    )
}

export default Topbar