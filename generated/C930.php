<?php
namespace AstroPHP\Internal\Generated;
final class C930 {
public static function f930($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
C1615::f1615(($l7 + 8) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
do {
$t0 = $l7 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$t2 = $l7 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = unpack('V', $__astroPHP_M, $t2)[1];
$l9 = ($l8 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l8 + 8) & 0xFFFFFFFF;
$l8 = $l8;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l5;
do {
do {
do {
do {
do {
$l5 = $l8;
$t3 = $l5; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ord($__astroPHP_M[$t3]);
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 5; } elseif ($t4 === 2) { break 5; } elseif ($t4 === 3) { break 5; } elseif ($t4 === 4) { break 5; } elseif ($t4 === 5) { break 5; } elseif ($t4 === 6) { break 1; } elseif ($t4 === 7) { break 5; } elseif ($t4 === 8) { break 5; } elseif ($t4 === 9) { break 5; } elseif ($t4 === 10) { break 3; } elseif ($t4 === 11) { break 5; } elseif ($t4 === 12) { break 4; } else { break 5; }
} while (false);
$t5 = $l5 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
C932::f932($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroPHP_M, $t5)[1]) + 8) & 0xFFFFFFFF, $l6);
break 4;
} while (false);
$t6 = $l5 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
C1615::f1615($l7, ((unpack('V', $__astroPHP_M, $t6)[1]) + 8) & 0xFFFFFFFF);
$t7 = $l7 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l5 === 0);
if ($t8) { break 3; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t9 = $l7; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l8 = unpack('V', $__astroPHP_M, $t9)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
C933::f933($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l11 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l11;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t10 = $l11;
if ($t10) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l5 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
C933::f933($l0, $l1, $l2, $l3, $l4, ((unpack('V', $__astroPHP_M, $t11)[1]) + 16) & 0xFFFFFFFF, $l6);
$t12 = $l5 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l5 + 24; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 255);
if ($t14) { break 2; }
C933::f933($l0, $l1, $l2, $l3, $l4, ($l5 + 24) & 0xFFFFFFFF, $l6);
break 2;
} while (false);
$t15 = $l5 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l5 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l5 + 8; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) === 255);
if ($t17) { break 1; }
C932::f932($l0, $l1, $l2, $l3, $l4, ($l5 + 8) & 0xFFFFFFFF, $l6);
} while (false);
$l11 = (int)(($l10 === $l9));
$l5 = ($l10 + (($l11) ? 0 : 8)) & 0xFFFFFFFF;
$l8 = $l10;
$t18 = ($l11 === 0);
if ($t18) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l7 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
