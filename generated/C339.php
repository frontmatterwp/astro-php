<?php
namespace AstroPHP\Internal\Generated;
final class C339 {
public static function f339($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
C332::f332(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$l0 = 4;
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 7; } elseif ($t2 === 3) { break 1; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 2; } else { break 7; }
} while (false);
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) !== 1953063287);
if ($t4) { break 1; }
$l0 = 5;
break 7;
} while (false);
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l0 = (((unpack('V', $__astroPHP_M, $t5)[1]) === 1668184435)) ? 39 : 4;
break 6;
} while (false);
do {
$t6 = C1937::f1937($l2, 1079260, $l3);
$t7 = $t6;
if ($t7) { break 1; }
$l0 = 49;
break 6;
} while (false);
do {
$t8 = C1937::f1937($l2, 1079267, $l3);
$t9 = $t8;
if ($t9) { break 1; }
$l0 = 46;
break 6;
} while (false);
$l0 = 4;
$t10 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ($t10 === 0) { break 2; } elseif ($t10 === 1) { break 1; } elseif ($t10 === 2) { break 5; } elseif ($t10 === 3) { break 5; } elseif ($t10 === 4) { break 3; } elseif ($t10 === 5) { break 4; } else { break 5; }
} while (false);
do {
$t11 = C1937::f1937($l2, 1079274, $l3);
$t12 = $t11;
if ($t12) { break 1; }
$l0 = 53;
break 5;
} while (false);
$l0 = 4;
$t13 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 4; } elseif ($t13 === 2) { break 4; } elseif ($t13 === 3) { break 4; } elseif ($t13 === 4) { break 2; } elseif ($t13 === 5) { break 3; } else { break 4; }
} while (false);
do {
$t14 = C1937::f1937($l2, 1079276, $l3);
$t15 = $t14;
if ($t15) { break 1; }
$l0 = 50;
break 4;
} while (false);
$l0 = 4;
$t16 = ($l3 + 4294967291) & 0xFFFFFFFF;
if ($t16 === 0) { break 1; } elseif ($t16 === 1) { break 2; } else { break 3; }
} while (false);
do {
$t17 = C1937::f1937($l2, 1079277, $l3);
$t18 = $t17;
if ($t18) { break 1; }
$l0 = 52;
break 3;
} while (false);
$l0 = 4;
$t19 = ($l3 !== 6);
if ($t19) { break 2; }
} while (false);
$t20 = C1937::f1937($l2, 1079282, $l3);
$l0 = ($t20) ? 4 : 51;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
