<?php
namespace AstroPHP\Internal\Generated;
final class C212 {
public static function f212($l0) {
\AstroPHP\Internal\Budget::enter();
try {
do {
$l0 = $l0 & 255;
$t0 = ((($l0 + 4294967291) & 0xFFFFFFFF) < 34);
if ($t0) { break 1; }
$t1 = ((($l0 + 4294967208) & 0xFFFFFFFF) <= 3);
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
return 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
