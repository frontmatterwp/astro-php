<?php
namespace AstroPHP\Internal\Generated;
final class C1915 {
public static function f1915($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 0;
do {
$t0 = ((($l0 + 4294967126) & 0xFFFFFFFF) > 125781);
if ($t0) { break 1; }
do {
do {
do {
$t1 = ($l0 >> (10 & 31)) + 1155243; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((((ord($__astroPHP_M[$t1])) << (4 & 31)) & 0xFFFFFFFF) | (($l0 >> (6 & 31)) & 15)) + 1159648; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l1 = ord($__astroPHP_M[$t2]);
$t3 = ($l1 < 62);
if ($t3) { break 1; }
$l2 = ($l1 + 4294967234) & 0xFFFFFFFF;
$t4 = ($l1 >= 83);
if ($t4) { break 2; }
$l1 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$t5 = $l1 + 1159108; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (((ord($__astroPHP_M[$t5])) << (3 & 31)) & 0xFFFFFFFF) + 1159152; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l2 = (1 << ($l2 & 31)) & 0xFFFFFFFF;
$l3 = (unpack('P', $__astroPHP_M, $t6)[1]) ^ (($l2 & 1046526) ? 0 : -1);
$t7 = $l1 + 1159109; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l4 = (ord($__astroPHP_M[$t7]));
do {
$t8 = (($l2 & 1247233) === 0);
if ($t8) { break 1; }
$l3 = __rotl64($l3, ($l4 & 255));
break 4;
} while (false);
$l3 = __shru64($l3, $l4);
break 3;
} while (false);
$t9 = (($l1 << (3 & 31)) & 0xFFFFFFFF) + 1159152; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l3 = unpack('P', $__astroPHP_M, $t9)[1];
break 2;
} while (false);
C1881::f1881($l2, 21, 1155640);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ((__shru64($l3, $l0)) & 0xFFFFFFFF);
} while (false);
return $l1 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
