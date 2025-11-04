const nan = NaN;
const ratings_matrix = [[2, 6, 7, 4], 
                        [3, 7, nan, 4],
                        [nan, 3, 3, 1],
                        [1, 2, 2, 3],
                        [1, nan, 1, 2]];
                        function specified_rating_indices(u) {
                            let indices = [];
                            for (let i = 0; i < u.length; i++) {
                                for (let j = 0; j < u[i].length; j++) {
                                    if (isFinite(u[i][j])) {
                                        indices.push([i, j]);
                                    }
                                }
                            }
                            return indices;
                        }
                        
                        function mean(u) {
                            let specified_ratings = [];
                            let indices = specified_rating_indices(u);
                            for (let i = 0; i < indices.length; i++) {
                                specified_ratings.push(u[indices[i][0]][indices[i][1]]);
                            }
                            let m = specified_ratings.reduce((a, b) => a + b, 0) / specified_ratings.length;
                            return m;
                        }
                        
                        function all_user_mean_ratings(ratings_matrix) {
                            let means = [];
                            for (let i = 0; i < ratings_matrix.length; i++) {
                                means.push(mean(ratings_matrix[i]));
                            }
                            return means;
                        }
                        
                        function get_mean_centered_ratings_matrix(ratings_matrix) {
                            let users_mean_rating = all_user_mean_ratings(ratings_matrix);
                            let mean_centered_ratings_matrix = [];
                            for (let i = 0; i < ratings_matrix.length; i++) {
                                let row = [];
                                for (let j = 0; j < ratings_matrix[i].length; j++) {
                                    row.push(ratings_matrix[i][j] - users_mean_rating[i]);
                                }
                                mean_centered_ratings_matrix.push(row);
                            }
                            return mean_centered_ratings_matrix;
                        }
                        
                        let mean_centered_ratings_matrix = get_mean_centered_ratings_matrix(ratings_matrix);
                        
                        function pearson(u, v) {
                            let mean_u = mean(u);
                            let mean_v = mean(v);
                            let specified_rating_indices_u = new Set(specified_rating_indices(u).map(JSON.stringify));
                            let specified_rating_indices_v = new Set(specified_rating_indices(v).map(JSON.stringify));
                            let mutually_specified_ratings_indices = new Set([...specified_rating_indices_u].filter(x => specified_rating_indices_v.has(x))).values();
                            mutually_specified_ratings_indices = Array.from(mutually_specified_ratings_indices).map(JSON.parse);
                            let u_mutually = [];
                            let v_mutually = [];
                            for (let i = 0; i < mutually_specified_ratings_indices.length; i++) {
                                let index = mutually_specified_ratings_indices[i];
                                u_mutually.push(u[index[0]][index[1]]);
                                v_mutually.push(v[index[0]][index[1]]);
                            }
                            let centralized_mutually_u = u_mutually.map(x => x - mean_u);
                            let centralized_mutually_v = v_mutually.map(x => x - mean_v);
                            let result = 0;
                            for (let i = 0; i < centralized_mutually_u.length; i++) {
                                result += centralized_mutually_u[i] * centralized_mutually_v[i];
                            }
                            result = result / (Math.sqrt(centralized_mutually_u.map(x => x * x).reduce((a, b) => a + b, 0)) * Math.sqrt(centralized_mutually_v.map(x => x * x).reduce((a, b) => a + b, 0)));
                            return result;
                        }
                        
function get_user_similarity_value_for(u_index, ratings_matrix) {
    const user_ratings = ratings_matrix[u_index];
    const similarity_value = Array.from({length: ratings_matrix.length}, (_, i) => pearson(ratings_matrix[i], user_ratings));
    return similarity_value;
  }
  
  function get_user_similarity_matrix(ratings_matrix) {
    const similarity_matrix = [];
    for (let u_index = 0; u_index < ratings_matrix.length; u_index++) {
      const similarity_value = get_user_similarity_value_for(u_index, ratings_matrix);
      similarity_matrix.push(similarity_value);
    }
    return similarity_matrix;
  }
  
  const user_similarity_matrix = get_user_similarity_matrix(ratings_matrix);
  function predict(u_index, i_index, k) {
    const users_mean_rating = all_user_mean_ratings(ratings_matrix);
    const similarity_value = user_similarity_matrix[u_index];
    let sorted_users_similar = similarity_value.slice().sort().reverse();
    const users_rated_item = specified_rating_indices(ratings_matrix.map(x => x[i_index]))[0];
    const ranked_similar_user_rated_item = sorted_users_similar.filter(u => users_rated_item.includes(u));
    let top_k_similar_user;
    if (k < ranked_similar_user_rated_item.length) {
      top_k_similar_user = ranked_similar_user_rated_item.slice(0, k);
    } else {
      top_k_similar_user = ranked_similar_user_rated_item;
    }
    const ratings_in_item = mean_centered_ratings_matrix.map(x => x[i_index]);
    const top_k_ratings = top_k_similar_user.map(u => ratings_in_item[u]);
    const top_k_similarity_value = top_k_similar_user.map(u => similarity_value[u]);
    const r_hat = users_mean_rating[u_index] + top_k_ratings.reduce((acc, cur, i) => acc + cur * top_k_similarity_value[i], 0) / top_k_similarity_value.reduce((acc, cur) => acc + Math.abs(cur), 0);
    return r_hat;
  }
  
  function predict_top_k_items_of_user(u_index, k_items, k_users) {
    const items = [];
    for (let i_index = 0; i_index < ratings_matrix[0].length; i_index++) {
      if (isNaN(ratings_matrix[u_index][i_index])) {
        const rating = predict(u_index, i_index, k_users);
        items.push([i_index, rating]);
      }
    }
    items.sort((a, b) => b[1] - a[1]);
    return items.slice(0, k_items).map(x => x[0]).reverse();
  }
  
  console.log(predict_top_k_items_of_user(2, 2, 2));
  
alert(predict_top_k_items_of_user(2, 2, 2))