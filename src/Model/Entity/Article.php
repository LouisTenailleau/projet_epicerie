<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Article Entity
 *
 * @property int $id
 * @property int $article_groups_id
 * @property int $ordre
 * @property string $nom
 *
 * @property \App\Model\Entity\ArticleGroup $article_group
 * @property \App\Model\Entity\AchatLigne[] $achat_lignes
 */
class Article extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'article_groups_id' => true,
        'ordre' => true,
        'nom' => true,
        'article_group' => true,
        'achat_lignes' => true,
    ];
}
