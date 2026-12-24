<?php
namespace AstroPHP\Internal\Generated;
final class C1938 {
public static function f1938($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
do {
do {
do {
do {
$l1 = unpack('q', pack('e', $l0))[1];
$t0 = ($l1 < 4503599627370496);
if ($t0) { break 1; }
$t1 = __ltu64(9218868437227405311, $l1);
if ($t1) { break 4; }
$l3 = 4294966273;
do {
$l2 = __shru64($l1, 32);
$t2 = ($l2 === 1072693248);
if ($t2) { break 1; }
$l4 = ($l2 & 0xFFFFFFFF);
break 3;
} while (false);
$l4 = 1072693248;
$t3 = ($l1 & 0xFFFFFFFF);
if ($t3) { break 2; }
$s0 = 0.0;
return $s0;
} while (false);
do {
$t4 = ($l0 != (0.0));
if ($t4) { break 1; }
$s0 = -INF;
return $s0;
} while (false);
$t5 = ($l1 < 0);
if ($t5) { break 2; }
$l1 = unpack('q', pack('e', ($l0 * (18014398509481984.0))))[1];
$l4 = ((__shru64($l1, 32)) & 0xFFFFFFFF);
$l3 = 4294966219;
} while (false);
$l4 = ($l4 + 614242) & 0xFFFFFFFF;
$l0 = (unpack('e', pack('q', (((((($l4 & 1048575) + 1072079006) & 0xFFFFFFFF)) << (32 & 63)) | ($l1 & 4294967295))))[1]) + (-1.0);
$l5 = $l0 * ($l0 * (0.5));
$l6 = unpack('e', pack('q', ((unpack('q', pack('e', ($l0 - $l5)))[1]) & -4294967296)))[1];
$l7 = $l6 * (1.4426950407214463);
$l8 = (float)__s32(((($l4 >> (20 & 31)) + $l3) & 0xFFFFFFFF));
$l9 = $l7 + $l8;
$t6 = ($l0 - $l6) - $l5;
$l0 = __fdiv($l0, ($l0 + (2.0)));
$t7 = $l7 + ($l8 - $l9);
$l7 = $l0 * $l0;
$t8 = $l0;
$l0 = $l7 * $l7;
$l0 = $t6 + ($t8 * ($l5 + (($l0 * (($l0 * (($l0 * (0.15313837699209373)) + (0.22222198432149784))) + (0.3999999999940942))) + ($l7 * (($l0 * (($l0 * (($l0 * (0.14798198605116586)) + (0.1818357216161805))) + (0.2857142874366239))) + (0.6666666666666735))))));
$s0 = $l9 + ($t7 + (($l0 * (1.4426950407214463)) + (($l0 + $l6) * (1.6751713164886512E-10))));
return $s0;
} while (false);
$l0 = __fdiv(($l0 - $l0), (0.0));
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
