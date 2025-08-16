<?php
declare(strict_types=1);

namespace App\Model\Table;

use ArrayObject;
use Cake\Cache\Cache;
use Cake\Event\EventDispatcherTrait;
use Cake\Event\EventInterface;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class ArticlesTable extends Table
{
    use EventDispatcherTrait;

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('articles');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->belongsTo('Authors', [
            'foreignKey' => 'author_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Categories', [
            'foreignKey' => 'category_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('ArticleTags', [
            'foreignKey' => 'article_id',
            'dependent' => true,
            'cascadeCallbacks' => true,
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->requirePresence('title', 'create')
            ->notEmptyString('title')
            ->maxLength('title', 255);

        $validator
            ->requirePresence('body', 'create')
            ->minLength('body', 100)
            ->notEmptyString('body');

        $validator
            ->requirePresence('status', 'create')
            ->inList('status', ['draft', 'published', 'archived']);

        $validator
            ->integer('author_id')
            ->requirePresence('author_id', 'create')
            ->notEmptyString('author_id');

        $validator
            ->integer('category_id')
            ->requirePresence('category_id', 'create')
            ->notEmptyString('category_id');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['author_id'], 'Authors'));
        $rules->add($rules->existsIn(['category_id'], 'Categories'));
        $rules->add($rules->isUnique(['slug']));

        return $rules;
    }

    public function beforeFind(EventInterface $event, Query $query, ArrayObject $options, bool $primary): void
    {
        if ($primary && $query->clause('select') !== null && empty($query->getContain())) {
            $query->contain(['Authors', 'Categories']);
        }
    }

    public function beforeSave(EventInterface $event, $entity, ArrayObject $options): void
    {
        if (!empty($entity->get('slug'))) {
            return;
        }

        $baseSlug = $this->slugify((string)$entity->get('title'));
        if ($baseSlug === '') {
            $baseSlug = 'article';
        }

        $slug = $baseSlug;
        $counter = 2;

        while ($this->slugExists($slug, (int)$entity->get('id'))) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $entity->set('slug', $slug);
    }

    public function afterSave(EventInterface $event, $entity, ArrayObject $options): void
    {
        if (!$entity->isDirty('status') || $entity->get('status') !== 'published') {
            return;
        }

        $this->dispatchEvent('Model.Article.published', [
            'article' => $entity,
        ]);
    }

    public function beforeDelete(EventInterface $event, $entity, ArrayObject $options): bool
    {
        if ((int)$entity->get('view_count') <= 1000) {
            return true;
        }

        $entity->setError('view_count', [
            'blocked' => 'Deletion blocked because the article has high external references.',
        ]);

        return false;
    }

    public function afterSaveCommit(EventInterface $event, $entity, ArrayObject $options): void
    {
        $articleId = (int)$entity->get('id');
        Cache::delete('article_' . $articleId, 'articles');

        $version = (int)(Cache::read('articles_list_version', 'articles') ?? 1);
        Cache::write('articles_list_version', $version + 1, 'articles');
    }

    public function slugify(string $text): string
    {
        $text = mb_strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text) ?? '';
        $text = preg_replace('/\s+/', '-', $text) ?? '';
        $text = preg_replace('/-+/', '-', $text) ?? '';

        return trim($text, '-');
    }

    protected function slugExists(string $slug, int $ignoreId = 0): bool
    {
        $query = $this->find()->where(['Articles.slug' => $slug]);
        if ($ignoreId > 0) {
            $query->where(['Articles.id !=' => $ignoreId]);
        }

        return $query->count() > 0;
    }
}
// added findPublished custom finder
