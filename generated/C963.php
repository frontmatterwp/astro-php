<?php
namespace AstroPHP\Internal\Generated;
final class C963 {
public static function f963($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = ($l2 >= 4);
if ($t0) { break 1; }
$l3 = $l2;
$l4 = $l1;
$l5 = $l0;
break 2;
} while (false);
$l0 = $l0;
$l1 = $l1;
$l6 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l6;
do {
$l0 = $l0;
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = $l1;
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t1)[1]) === (unpack('V', $__astroPHP_M, $t2)[1]));
if ($t3) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l3 = $l2;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l4 = $l1;
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l5 = $l0;
$l0 = $l0;
$l1 = $l1;
$l6 = $l2;
$t4 = ($l2 > 3);
if ($t4) { continue 1; }
break;
}
} while (false);
$l2 = $l5;
$l0 = $l4;
do {
do {
$l1 = $l3;
$t5 = ($l1 > 1);
if ($t5) { break 1; }
$l1 = $l1;
$l0 = $l0;
$l2 = $l2;
break 2;
} while (false);
do {
$t6 = $l2; if ($t6 < 0 || $t6 + 2 > $__astroPHP_N) __oob($t6);
$t7 = $l0; if ($t7 < 0 || $t7 + 2 > $__astroPHP_N) __oob($t7);
$t8 = (((ord($__astroPHP_M[$t6]) | (ord($__astroPHP_M[$t6 + 1]) << 8))) === ((ord($__astroPHP_M[$t7]) | (ord($__astroPHP_M[$t7 + 1]) << 8))));
if ($t8) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l1 = ($l1 + 4294967294) & 0xFFFFFFFF;
$l0 = ($l0 + 2) & 0xFFFFFFFF;
$l2 = ($l2 + 2) & 0xFFFFFFFF;
} while (false);
$l6 = $l2;
$l0 = $l0;
$l2 = 1;
do {
$t9 = ($l1 === 0);
if ($t9) { break 1; }
$t10 = $l6; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = $l0; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l2 = (int)(((ord($__astroPHP_M[$t10])) === (ord($__astroPHP_M[$t11]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
