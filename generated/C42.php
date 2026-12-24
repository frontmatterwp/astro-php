<?php
namespace AstroPHP\Internal\Generated;
final class C42 {
public static function f42($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } else { break 4; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
$l4 = ($l1 << (5 & 31)) & 0xFFFFFFFF;
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = ((unpack('V', $__astroPHP_M, $t5)[1]) + 20) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l1 = $l1;
C14::f14($l0, ($l1 + 4294967284) & 0xFFFFFFFF);
do {
do {
do {
do {
$t6 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ord($__astroPHP_M[$t6]);
if ($t7 === 0) { break 4; } elseif ($t7 === 1) { break 1; } elseif ($t7 === 2) { break 2; } elseif ($t7 === 3) { break 3; } else { break 4; }
} while (false);
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
C45::f45($l0, unpack('V', $__astroPHP_M, $t8)[1]);
break 3;
} while (false);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
C46::f46($l0, unpack('V', $__astroPHP_M, $t9)[1]);
break 2;
} while (false);
$t10 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
C47::f47($l0, ($l5 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l5 + 16) & 0xFFFFFFFF);
} while (false);
$l5 = ($l4 + 4294967264) & 0xFFFFFFFF;
$l4 = $l5;
$l1 = ($l1 + 32) & 0xFFFFFFFF;
$t11 = $l5;
if ($t11) { continue 1; }
break;
}
} while (false);
$t12 = $l3 + 24; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l1 === 0);
if ($t13) { break 3; }
do {
do {
do {
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ord($__astroPHP_M[$t14]);
if ($t15 === 0) { break 6; } elseif ($t15 === 1) { break 1; } elseif ($t15 === 2) { break 2; } elseif ($t15 === 3) { break 3; } else { break 6; }
} while (false);
$t16 = $l1 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
C45::f45($l0, unpack('V', $__astroPHP_M, $t16)[1]);
break 5;
} while (false);
$t17 = $l1 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
C46::f46($l0, unpack('V', $__astroPHP_M, $t17)[1]);
break 4;
} while (false);
$t18 = $l1 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l1 = unpack('V', $__astroPHP_M, $t18)[1];
C47::f47($l0, ($l1 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
C46::f46($l0, unpack('V', $__astroPHP_M, $t19)[1]);
break 2;
} while (false);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
C48::f48($l0, unpack('V', $__astroPHP_M, $t20)[1]);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
